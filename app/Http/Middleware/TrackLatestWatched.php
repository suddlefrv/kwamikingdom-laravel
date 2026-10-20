<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

class TrackLatestWatched
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $route = $request->route()->getName();

        if (in_array($route, ['watch.normal', 'watch.special'])) {
            $episodeId = $request->route('episodeid');
            $episode = DB::table('episodes')->where('id', $episodeId)->first();
            $season = DB::table('seasons')->where('id', $episode->seasonid ?? 0)->first();

            if ($episode && $season) {
                $newItem = [
                    "id" => $episode->id,
                    "seasonid" => $episode->seasonid,
                    "episode" => $episode->episode,
                    "thumbnail" => $episode->thumbnail,
                    "seasonorj" => $season->seasonorj,
                ];

                $existing = json_decode(base64_decode(Session::get('latestwatched', '')), true) ?? [];

                // Aynısı varsa çıkar
                $existing = collect($existing)->reject(fn($item) => $item['id'] == $episode->id)->values()->toArray();

                $existing[] = $newItem;

                // Encode edip session, cookie ve kullanıcıya yaz
                $encoded = base64_encode(json_encode($existing));
                Session::put('latestwatched', $encoded);

                if (auth()->check()) {
                    DB::table('accounts')->where('id', auth()->id())->update(['latestwatched' => $encoded]);
                }

                Cookie::queue('latestwatched', $encoded, 60 * 24 * 30); // 30 gün
            }
        }

        return $next($request);
    }
}
