<?php

namespace LaravelVisitorAnalytics\LaravelVisitorAnalytics\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use LaravelVisitorAnalytics\LaravelVisitorAnalytics\Models\Visit;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Jenssegers\Agent\Agent;


class TrackVisits
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $response = $next($request);

        if (! config('analytics.enabled', true)) {
            return $response;
        }

        $agent = new Agent();

        if ($request->isMethod('get') && !$agent->isRobot()) {

            $cacheKey = 'visited_' . str_replace('.', '_', $request->ip()) . '_' . md5($request->fullUrl());

            if (!Cache::has($cacheKey)) {
                Visit::create([
                    'user_id' => auth()->id(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'device' => $agent->device(),
                    'platform' => $agent->platform(),
                    'browser' => $agent->browser(),
                ]);

                Cache::put($cacheKey, true, now()->addDay());
            }
        }

        return $response;
    }
}
