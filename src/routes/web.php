<?php
use Illuminate\Support\Facades\Route;
use LaravelVisitorAnalytics\LaravelVisitorAnalytics\Http\Controllers\AnalyticsController;

Route::middleware(array_merge(['web'], config('analytics.middleware', ['auth'])))
    ->get(config('analytics.route_path', 'admin/analytics'), [AnalyticsController::class, 'index'])
    ->name('analytics.dashboard');