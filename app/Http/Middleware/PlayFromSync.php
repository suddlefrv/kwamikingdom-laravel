<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PlayFromSync
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        for ($i = 0; $i < 620; $i++) {
            $cookieName = "playfrom-$i";
            if ($request->hasCookie($cookieName)) {
                session(["playfrom-$i" => $request->cookie($cookieName)]);
            }
        }

        return $next($request);
    }
}
