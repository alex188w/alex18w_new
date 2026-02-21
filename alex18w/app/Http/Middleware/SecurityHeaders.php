<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = [
            'Content-Security-Policy' => implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://alex18w.ru https://cdn.jsdelivr.net https://api.telegram.org https://api.proxyapi.ru",
                "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
                "img-src 'self' data: https://api.telegram.org https://api.openweathermap.org https://api.proxyapi.ru",
                "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net",
                "connect-src 'self' wss://alex18w.ru https://api.telegram.org https://api.openweathermap.org https://api.proxyapi.ru",
                "frame-src 'self' https://www.youtube.com https://telegram.org;",
                "frame-ancestors 'self'",
                "base-uri 'self'",
                "object-src 'none'"
            ]),
            'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains; preload',
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Cross-Origin-Resource-Policy' => 'same-origin',
            'Permissions-Policy' => 'geolocation=(), microphone=(), camera=()',
            'X-XSS-Protection' => '1; mode=block', // для старых браузеров
        ];

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }
}
