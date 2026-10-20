<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use function Pest\Laravel\put;

class SetLocaleFromSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Eğer oturumda 'locale' yoksa IP'den ülke bak
        if (!Session::has('locale')) {

                try {
                    // Basit bir IP to Country API kullanıyoruz (örnek: ipinfo.io)
                    $ip = $request->ip();
                    $response = Http::get("https://ipinfo.io/{$ip}/json?token=b99e24a11da7cc");

                    if ($response->successful()) {
                        $country = $response->json('country');

                        if ($country === 'TR') {
                            Session::put('locale', 'tr');
                        } else {
                            Session::put('locale', 'en');
                        }
                    } else {
                        Session::put('locale', 'en'); // API çökerse default İngilizce yapalım
                    }
                } catch (\Exception $e) {
                    Session::put('locale', 'en'); // Hata olursa yine default
                }
            }



        App::setLocale(Session::get('locale', config('app.locale')));

        return $next($request);
    }
}
