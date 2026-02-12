<?php


namespace LaravelVisitorAnalytics\LaravelVisitorAnalytics\Http\Controllers;


use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use LaravelVisitorAnalytics\LaravelVisitorAnalytics\Models\Visit;

class AnalyticsController
{
    public function index()
    {
        $days = 7;
        $visitData = Visit::where('created_at', '>=', now()->subDays($days))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date');

        $topPages = Visit::select('url', DB::raw('count(*) as total'))
            ->groupBy('url')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        $stats = [
            'total_visits' => Visit::count(),
            'unique_ips'   => Visit::distinct('ip_address')->count(),
            'today_visits' => Visit::whereDate('created_at', Carbon::today())->count(),
        ];

        return view('analytics::dashboard', compact('visitData', 'topPages', 'stats'));
    }

}