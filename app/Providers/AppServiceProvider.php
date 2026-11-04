<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Cache;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Lang::handleMissingKeysUsing(function (string $key, array $replace, ?string $locale, bool $fallback): ?string {
            if (($locale ?: config('app.locale')) === 'en') {
                return null;
            }

            $english = app('translator')->get($key, $replace, 'en');

            return $english !== $key ? $english : null;
        });

        RateLimiter::for('api', function ($request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        App::setLocale(Session::get('locale', config('app.locale')));

        Blade::if('humanDate', function ($datetime) {
            if (!$datetime) return false;
            try {
                return Carbon::parse($datetime)->diffForHumans();
            } catch (\Exception $e) {
                return $datetime;
            }
        });

        /*
         *  Global Dosya Çağırım İşlemleri
         *
         * **/
        View::composer('*', function ($view) {
            $footerSeasons = Cache::remember('view.footer_seasons', now()->addMinutes(10), function () {
                return DB::table('seasons')
                    ->where('maintenance', 0)
                    ->where('isspecial', 'false')
                    ->orderBy('seasonorj')
                    ->get();
            });

            $view->with('footerSeasons', $footerSeasons);

            $view->with('activeVisitors', Cache::remember('view.active_visitors', now()->addSeconds(20), function () {
                return DB::table('active_visitors')
                    ->where('last_seen_at', '>=', now()->subMinutes(5))
                    ->select('country_code', DB::raw('COUNT(*) as visitors'))
                    ->groupBy('country_code')
                    ->orderByDesc('visitors')
                    ->get();
            }));
        });

        $seasons = Cache::remember('view.seasons', now()->addMinutes(10), fn () => DB::table('seasons')->get());
        View::share('seasons', $seasons);
        //
    }
}
