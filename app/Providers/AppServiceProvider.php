<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;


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
            $footerSeasons = DB::table('seasons')
                ->where('maintenance', 0)
                ->where('isspecial', 'false')
                ->get();

            $view->with('footerSeasons', $footerSeasons);
        });



        $seasons = DB::table("seasons")->get();
        View::share('seasons', $seasons);
        //
    }
}
