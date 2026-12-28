<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class TrackUniqueVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('GET') && ! $request->is('admin*') && ! $request->is('sitemap.xml')) {
            $ip = $request->ip() ?? '127.0.0.1';
            $today = now()->toDateString();

            $exists = Visitor::where('ip_address', $ip)
                ->whereDate('visit_date', $today)
                ->exists();

            if (! $exists) {
                $location = $this->resolveLocation($ip);

                Visitor::create([
                    'ip_address' => $ip,
                    'country' => $location['country'],
                    'region' => $location['region'],
                    'city' => $location['city'],
                    'path' => '/' . ltrim($request->path(), '/'),
                    'user_agent' => substr((string) $request->userAgent(), 0, 255),
                    'visit_date' => $today,
                ]);
            }
        }

        return $next($request);
    }

    private function resolveLocation(string $ip): array
    {
        if (in_array($ip, ['127.0.0.1', '::1'], true)) {
            return [
                'country' => 'Localhost',
                'region' => 'Local',
                'city' => 'Development',
            ];
        }

        try {
            $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}?fields=status,country,regionName,city");
            if ($response->ok() && $response->json('status') === 'success') {
                return [
                    'country' => $response->json('country'),
                    'region' => $response->json('regionName'),
                    'city' => $response->json('city'),
                ];
            }
        } catch (\Throwable) {
            // Fail silently if geolocation API is unreachable
        }

        return [
            'country' => 'Unknown',
            'region' => null,
            'city' => null,
        ];
    }
}
