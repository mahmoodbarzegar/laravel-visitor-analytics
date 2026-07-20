<?php


namespace LaravelVisitorAnalytics\LaravelVisitorAnalytics\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use LaravelVisitorAnalytics\LaravelVisitorAnalytics\Models\Visit;

class AnalyticsController
{
    public function index(Request $request)
    {
        $days = (int) $request->query('days', config('analytics.dashboard_days', 7));
        $days = max(1, min($days, 365));

        $visitData = Visit::where('created_at', '>=', now()->subDays($days))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->pluck('count', 'date');

        $topPagesLimit = config('analytics.top_pages_limit', 10);

        $topPages = Visit::select('url', DB::raw('count(*) as total'))
            ->groupBy('url')
            ->orderBy('total', 'desc')
            ->limit($topPagesLimit)
            ->get();

        $stats = [
            'total_visits' => Visit::count(),
            'unique_ips'   => Visit::distinct('ip_address')->count(),
            'today_visits' => Visit::whereDate('created_at', Carbon::today())->count(),
        ];

        return view('analytics::dashboard', compact('visitData', 'topPages', 'stats'));
    }

}