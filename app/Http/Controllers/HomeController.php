<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\HomepageScheduleItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function index()
    {
        $latestWatched = Session::get('latestwatched');
        $episodes = [];

        if ($latestWatched) {
            $decoded = json_decode(base64_decode($latestWatched), true) ?: [];
            $reversed = array_reverse($decoded);
            $limited = array_slice($reversed, 0, 8);

            $watchedIds = collect($limited)->pluck('id')->filter()->values();
            $watchedEpisodeRows = DB::table('episodes')
                ->whereIn('id', $watchedIds)
                ->get()
                ->keyBy('id');
            $seasonIds = $watchedEpisodeRows->pluck('seasonid')->filter()->unique()->values();
            $watchedSeasons = DB::table('seasons')->whereIn('id', $seasonIds)->get()->keyBy('id');
            $progressRows = Auth::id()
                ? DB::table('watched_episodes')
                    ->where('user_id', Auth::id())
                    ->whereIn('episode_id', $watchedIds)
                    ->get()
                    ->keyBy('episode_id')
                : collect();

            foreach ($limited as $item) {
                $episode = $watchedEpisodeRows->get($item['id'] ?? 0);
                if (!$episode) {
                    continue;
                }

                $season = $watchedSeasons->get($episode->seasonid);
                $izlemeGecmis = $progressRows->get($episode->id);

                $playtime = $izlemeGecmis != null
                    ? gmdate('i:s', $izlemeGecmis->seconds)
                    : '00:00';

                $episodes[] = (object) [
                    'data' => $episode,
                    'season' => $season,
                    'time' => $playtime,
                ];
            }
        }

        $specials = DB::table('episodes')
            ->where('isspecial', 'true')
            ->get();

        $specialSeasons = DB::table('seasons')
            ->whereIn('id', $specials->pluck('seasonid')->filter()->unique())
            ->where('isspecial', 'true')
            ->get()
            ->keyBy('id');

        foreach ($specials as $special) {
            $season = $specialSeasons->get($special->seasonid);

            $special->season = $season;
            $this->hydrateMedia($special, $season);
        }

        $latestEpisodes = DB::table('episodes')
            ->where([
                ['isspecial', 'false'],
                ['isclip', 'false'],
                ['visible', true],
            ])
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        $latestSeasons = DB::table('seasons')
            ->whereIn('id', $latestEpisodes->pluck('seasonid')->filter()->unique())
            ->get()
            ->keyBy('id');

        foreach ($latestEpisodes as $ep) {
            $season = $latestSeasons->get($ep->seasonid);
            $ep->season = $season;
            $this->hydrateMedia($ep, $season);
        }

        $stats = Cache::remember('home.stats', now()->addMinutes(2), function () {
            return [
                'seasons' => DB::table('seasons')->where('isspecial', 'false')->where('maintenance', 0)->count(),
                'episodes' => DB::table('episodes')->where('isspecial', 'false')->where('isclip', 'false')->where('visible', true)->count(),
                'specials' => DB::table('episodes')->where('isspecial', 'true')->count(),
            ];
        });

        $today = Carbon::today();
        $scheduleSource = DB::table('episodes')
            ->whereNotNull('releasedate')
            ->where('releasedate', '!=', '')
            ->whereBetween('releasedate', [
                $today->copy()->subDays(3)->toDateString(),
                $today->copy()->addDays(30)->toDateString(),
            ])
            ->orderBy('releasedate')
            ->get();

        $scheduleSeasons = DB::table('seasons')
            ->whereIn('id', $scheduleSource->pluck('seasonid')->filter()->unique())
            ->get()
            ->keyBy('id');

        foreach ($scheduleSource as $ep) {
            $season = $scheduleSeasons->get($ep->seasonid);
            $ep->season = $season;
            $this->hydrateMedia($ep, $season);
        }

        $manualSchedule = HomepageScheduleItem::query()
            ->where('is_active', true)
            ->where('release_at', '>=', $today->copy()->subDays(3))
            ->orderBy('release_at')
            ->orderBy('sort_order')
            ->get()
            ->map(function (HomepageScheduleItem $item) {
                return (object) [
                    'id' => 'manual-' . $item->id,
                    'display_title' => $item->title,
                    'heading' => $item->title,
                    'description' => $item->description,
                    'releasedate' => $item->release_at,
                    'watch_url' => $item->link_url ?: '#schedule',
                    'image' => $item->image_url ?: optimizedAsset('img/fav.png'),
                    'image_min' => $item->image_url ?: optimizedAsset('img/fav.png'),
                    'season' => null,
                    'episode' => null,
                    'is_manual' => true,
                    'is_featured' => $item->is_featured,
                ];
            });

        $scheduleSource = $scheduleSource
            ->concat($manualSchedule)
            ->sortBy([
                ['releasedate', 'asc'],
                ['is_featured', 'desc'],
            ])
            ->values();

        $calendarDays = [];
        for ($i = 0; $i < 30; $i++) {
            $date = $today->copy()->subDays(2)->addDays($i);
            $key = $date->toDateString();
            $items = $scheduleSource->filter(function ($ep) use ($key) {
                try {
                    return Carbon::parse($ep->releasedate)->toDateString() === $key;
                } catch (\Exception $e) {
                    return false;
                }
            })->values();

            $calendarDays[] = [
                'date' => $date,
                'key' => $key,
                'isToday' => $date->isToday(),
                'count' => $items->count(),
                'items' => $items,
            ];
        }

        $upcoming = $scheduleSource
            ->filter(function ($ep) use ($today) {
                try {
                    return Carbon::parse($ep->releasedate)->gte($today);
                } catch (\Exception $e) {
                    return false;
                }
            })
            ->take(8)
            ->values();

        $featured = $latestEpisodes->first() ?: $specials->first();
        $nextDrop = $upcoming->firstWhere('is_featured', true) ?: $upcoming->first();

        return view('home', compact(
            'specials',
            'episodes',
            'latestEpisodes',
            'stats',
            'calendarDays',
            'upcoming',
            'featured',
            'nextDrop'
        ));
    }

    private function hydrateMedia($episode, $season = null): void
    {
        $isSpecial = ($episode->isspecial ?? 'false') === 'true';
        $episode->watch_url = $isSpecial
            ? url("watch/special/{$episode->seasonid}/{$episode->id}")
            : url("watch/{$episode->seasonid}/{$episode->id}/{$episode->episode}");

        if ($isSpecial) {
            $episode->image = optimizedAsset("episodes/specials/{$episode->episode}.png");
            $episode->image_min = $episode->image;
        } elseif ($season) {
            $episode->image = optimizedAsset("episodes/{$season->seasonorj}{$episode->episode}/{$season->seasonorj}{$episode->episode}.png");
            $episode->image_min = optimizedAsset("episodes/{$season->seasonorj}{$episode->episode}/{$season->seasonorj}{$episode->episode}-min.png");
        } else {
            $episode->image = optimizedAsset('img/fav.png');
            $episode->image_min = $episode->image;
        }

        $episode->display_title = $season
            ? strip_tags(getEpName($episode->videosource, $season->seasonorj))
            : strip_tags($episode->heading ?? '');
    }
}
