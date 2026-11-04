<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;

class AvailabilityController extends Controller
{
    public function index()
    {
        $availability = Cache::remember('availability.page', now()->addMinutes(2), function () {
            $episodes = DB::table('episodes')
                ->leftJoin('seasons', 'seasons.id', '=', 'episodes.seasonid')
                ->where('episodes.isspecial', 'false')
                ->where('episodes.isclip', 'false')
                ->where('episodes.visible', true)
                ->select([
                    'episodes.id',
                    'episodes.seasonid',
                    'episodes.episode',
                    'episodes.heading',
                    'episodes.videosource',
                    'episodes.captions',
                    'seasons.seasonorj',
                    'seasons.heading as season_heading',
                ])
                ->orderBy('seasons.seasonorj')
                ->orderBy('episodes.episode')
                ->get();

            $responses = Http::pool(function (Pool $pool) use ($episodes) {
                foreach ($episodes as $episode) {
                    if (!filled($episode->videosource) || !filled($episode->seasonorj)) {
                        continue;
                    }

                    $pool->as((string) $episode->id)
                        ->timeout(8)
                        ->head($this->cdnPlaylistUrl($episode));
                }
            });

            $episodes->each(function ($episode) use ($responses) {
                $response = $responses[(string) $episode->id] ?? null;
                $episode->cdn_available = $response instanceof Response && $response->successful();
            });

            $seasons = $episodes
                ->groupBy('seasonid')
                ->map(function ($seasonEpisodes) {
                    $completed = $seasonEpisodes->filter(
                        fn ($episode) => $episode->cdn_available
                    )->count();
                    $total = $seasonEpisodes->count();

                    return [
                        'number' => $seasonEpisodes->first()->seasonorj,
                        'title' => $seasonEpisodes->first()->season_heading,
                        'total' => $total,
                        'completed' => $completed,
                        'missing' => $total - $completed,
                        'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
                        'episodes' => $seasonEpisodes,
                    ];
                })
                ->values();

            $total = $episodes->count();
            $completed = $episodes->filter(fn ($episode) => $episode->cdn_available)->count();

            return [
                'seasons' => $seasons,
                'total' => $total,
                'completed' => $completed,
                'missing' => $total - $completed,
                'percent' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
            ];
        });

        return view('availability', $availability);
    }

    private function cdnPlaylistUrl(object $episode): string
    {
        return "https://kwamik.b-cdn.net/episodes/kwmkngdm/s{$episode->seasonorj}/"
            . "{$episode->videosource}/master.m3u8";
    }
}
