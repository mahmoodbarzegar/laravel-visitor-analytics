<?php
use Illuminate\Support\Facades\Route;
use LaravelVisitorAnalytics\LaravelVisitorAnalytics\Http\Controllers\AnalyticsController;

Route::get('/admin/analytics', [AnalyticsController::class, 'index'])->name('analytics.dashboard');
