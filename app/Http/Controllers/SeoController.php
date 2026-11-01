<?php

namespace App\Http\Controllers;

use App\Models\Short;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /account\nDisallow: /login\nDisallow: /register\nDisallow: /api/\n\nSitemap: ".url('/sitemap.xml')."\n";

        return response($body, 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function sitemap(): Response
    {
        $xml = Cache::remember('seo.sitemap', now()->addMinutes(30), function () {
            $urls = collect([
                ['loc' => url('/'), 'changefreq' => 'daily', 'priority' => '1.0'],
                ['loc' => url('/specials'), 'changefreq' => 'weekly', 'priority' => '0.7'],
                ['loc' => url('/clips'), 'changefreq' => 'weekly', 'priority' => '0.6'],
                ['loc' => url('/credits'), 'changefreq' => 'monthly', 'priority' => '0.4'],
                ['loc' => url('/translation'), 'changefreq' => 'monthly', 'priority' => '0.3'],
                ['loc' => url('/availability'), 'changefreq' => 'monthly', 'priority' => '0.3'],
                ['loc' => url('/privacy-policy'), 'changefreq' => 'yearly', 'priority' => '0.1'],
                ['loc' => url('/terms-conditions'), 'changefreq' => 'yearly', 'priority' => '0.1'],
            ]);

            DB::table('seasons')
                ->where('isspecial', 'false')
                ->where('maintenance', 0)
                ->get(['id'])
                ->each(function ($season) use ($urls) {
                    $urls->push([
                        'loc' => route('season.show', $season->id),
                        'changefreq' => 'weekly',
                        'priority' => '0.8',
                    ]);
                });

            $publicSeasonIds = DB::table('seasons')
                ->where('maintenance', 0)
                ->pluck('id');

            DB::table('episodes')
                ->where('visible', true)
                ->where('isclip', 'false')
                ->whereIn('seasonid', $publicSeasonIds)
                ->get(['id', 'seasonid', 'episode', 'isspecial', 'releasedate'])
                ->each(function ($episode) use ($urls) {
                    $urls->push([
                        'loc' => $episode->isspecial === 'true'
                            ? route('watch.special', [$episode->seasonid, $episode->id])
                            : route('watch.normal', [$episode->seasonid, $episode->id, $episode->episode]),
                        'lastmod' => $episode->releasedate,
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ]);
                });

            Short::query()
                ->where('is_active', true)
                ->get(['id', 'updated_at'])
                ->each(function (Short $short) use ($urls) {
                    $urls->push([
                        'loc' => route('shorts.show', $short),
                        'lastmod' => $short->updated_at,
                        'changefreq' => 'monthly',
                        'priority' => '0.5',
                    ]);
                });

            $entries = $urls->map(function (array $item) {
                $lastmod = !empty($item['lastmod'])
                    ? '<lastmod>'.e(\Carbon\Carbon::parse($item['lastmod'])->toAtomString()).'</lastmod>'
                    : '';

                return '<url><loc>'.e($item['loc']).'</loc>'.$lastmod.'<changefreq>'.$item['changefreq'].'</changefreq><priority>'.$item['priority'].'</priority></url>';
            })->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$entries.'</urlset>';
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=1800');
    }
}
