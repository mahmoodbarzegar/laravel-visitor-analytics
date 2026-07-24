<?php

namespace LaravelVisitorAnalytics\LaravelVisitorAnalytics;

use Illuminate\Support\ServiceProvider;
use LaravelVisitorAnalytics\LaravelVisitorAnalytics\Http\Middleware\TrackVisits;

class AnalyticsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/analytics.php', 'analytics');

    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        $router = $this->app['router'];

        $router->aliasMiddleware('track.visits', TrackVisits::class);


        $this->loadViewsFrom(__DIR__.'/../src/resources/views', 'analytics');

        $this->loadRoutesFrom(__DIR__.'/../src/routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/analytics.php' => config_path('analytics.php'),
            ], 'analytics-config');
        }
    }
}
