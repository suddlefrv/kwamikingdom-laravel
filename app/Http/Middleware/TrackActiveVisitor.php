<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class TrackActiveVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $sessionId = $request->session()->getId();

        if ($sessionId !== '') {
            DB::table('active_visitors')->upsert([[
                'session_id' => $sessionId,
                'user_id' => $request->user()?->getAuthIdentifier(),
                'country_code' => $this->countryCode($request),
                'last_seen_at' => now(),
            ]], ['session_id'], ['user_id', 'country_code', 'last_seen_at']);
        }

        return $response;
    }

    private function countryCode(Request $request): string
    {
        $cloudflareCountry = strtoupper(trim((string) $request->header('CF-IPCountry')));
        if (preg_match('/^[A-Z]{2}$/', $cloudflareCountry)) {
            return $cloudflareCountry;
        }

        $language = (string) $request->header('Accept-Language');
        if (preg_match('/[-_]([A-Za-z]{2})(?:[,;]|$)/', $language, $matches)) {
            return strtoupper($matches[1]);
        }

        return 'UN';
    }
}
