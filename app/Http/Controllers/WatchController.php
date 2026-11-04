<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\WatchedEpisode;

class WatchController extends Controller
{
    public function normal($seasonid, $episodeid)
    {
        $season = DB::table('seasons')
            ->where('id', $seasonid)
            ->first(['id', 'heading', 'seasonorj', 'maintenance']);
        $episode = DB::table('episodes')
            ->where('id', $episodeid)
            ->where('seasonid', $seasonid)
            ->where('isspecial', 'false')
            ->where('isclip', 'false')
            ->where('visible', true)
            ->first([
                'id', 'seasonid', 'episode', 'videosource', 'sypnosis',
                'episodelong', 'isspecial', 'isclip', 'visible',
            ]);

        if (!$season || !$episode) return abort(404);
        $seasonEpisodes = DB::table('episodes')
            ->select(['id', 'seasonid', 'episode', 'videosource', 'isspecial'])
            ->where('seasonid', $seasonid)
            ->where('isspecial', 'false')
            ->where('isclip', 'false')
            ->where('visible', true)
            ->orderByRaw('CAST(episode AS UNSIGNED) ASC')
            ->get();
        $watched = null;
        if (auth()->check()) {
            $watched = WatchedEpisode::where('user_id', auth()->id())
                ->where('episode_id', $episode->id)
                ->first();
            $resume = $watched?->seconds ?? 0;
        }
        $region = session('region', 'tr');
        return view('watch', [
            'type' => 'normal',
            'season' => $season,
            'episode' => $episode,
            'seasonEpisodes' => $seasonEpisodes,
            'region' => $region,
            'resume' => $watched?->seconds ?? 0,
        ]);
    }

    public function storeTime(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $request->validate([
            'episode_id' => 'required|integer',
            'seconds' => 'required|integer',
        ]);

        WatchedEpisode::updateOrCreate(
            ['user_id' => auth()->id(), 'episode_id' => $request->episode_id],
            ['seconds' => $request->seconds]
        );

        return response()->json(['status' => 'ok']);
    }

    public function source($seasonid, $episodeid)
    {
        $season = DB::table('seasons')
            ->where('id', $seasonid)
            ->first(['id', 'heading', 'seasonorj', 'maintenance']);
        $episode = DB::table('episodes')
            ->where('id', $episodeid)
            ->where('seasonid', $seasonid)
            ->where('isclip', 'false')
            ->where('visible', true)
            ->first([
                'id', 'seasonid', 'episode', 'videosource', 'sypnosis',
                'episodelong', 'isspecial', 'isclip', 'visible',
            ]);

        if (!$season || !$episode || ($season->maintenance ?? 0) == 1) {
            abort(404);
        }

        return response()->json([
            'payload' => base64_encode($this->videoSource($season, $episode)),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function download($seasonid, $episodeid)
    {
        $season = DB::table('seasons')->where('id', $seasonid)->first();
        $episode = DB::table('episodes')
            ->where('id', $episodeid)
            ->where('seasonid', $seasonid)
            ->where('visible', true)
            ->first();

        if (!$season || !$episode) {
            abort(404);
        }

        return response()->json([
            'payload' => base64_encode($this->videoSource($season, $episode)),
        ])->header('Cache-Control', 'no-store, private');
    }

    public function special($seasonid, $episodeid)
    {
        $season = DB::table('seasons')
            ->where('id', $seasonid)
            ->where('isspecial', 'true')
            ->first(['id', 'heading', 'seasonorj', 'maintenance', 'isspecial']);
        $episode = DB::table('episodes')
            ->where('id', $episodeid)
            ->where('seasonid', $seasonid)
            ->where('isspecial', 'true')
            ->where('isclip', 'false')
            ->first([
                'id', 'seasonid', 'episode', 'videosource', 'sypnosis',
                'episodelong', 'isspecial', 'isclip', 'visible',
            ]);

        if (!$season || !$episode) return abort(404);
        $seasonEpisodes = DB::table('episodes')
            ->select(['id', 'seasonid', 'episode', 'videosource', 'isspecial'])
            ->where('seasonid', $seasonid)
            ->where('isspecial', 'true')
            ->where('isclip', 'false')
            ->orderByRaw('CAST(episode AS UNSIGNED) ASC')
            ->get();
        $watched = null;
        if (auth()->check()) {
            $watched = WatchedEpisode::where('user_id', auth()->id())
                ->where('episode_id', $episode->id)
                ->first();
            $resume = $watched?->seconds ?? 0;
        }
        $region = session('region', 'tr');
        return view('watch', [
            'type' => 'special',
            'season' => $season,
            'episode' => $episode,
            'seasonEpisodes' => $seasonEpisodes,
            'region' => $region,
            'resume' => $watched?->seconds ?? 0,
        ]);
    }

    private function videoSource(object $season, object $episode): string
    {
        return $episode->isspecial === 'true'
            ? "https://kwamik.b-cdn.net/episodes/kwmkngdm/specials/{$episode->episode}/master.m3u8"
            : "https://kwamik.b-cdn.net/episodes/kwmkngdm/s{$season->seasonorj}/{$episode->videosource}/master.m3u8";
    }
}
