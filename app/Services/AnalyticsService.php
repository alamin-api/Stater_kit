<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use App\Models\Taxonomy;
use App\Models\Tenant;

class AnalyticsService
{
    // Dashboard metrics
    public function getDashboardMetrics()
    {
        return Cache::remember('analytics:dashboard_metrics', 1800, function () {
            return [
                'total_users'        => User::count(),
               
            ];
        });
    }

    // Applications chart (last $range months)
    public function getApplicationsChartData(int $range = 8)
    {
        return Cache::remember("analytics:applications_chart:$range", 1800, function() use ($range) {
            $labels = [];
            $data = [];

            for ($i = $range - 1; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $labels[] = $date->format('M');
               
            }

            return compact('labels','data');
        });
    }



    // Clear cache
    public function clearCache()
    {
        Cache::forget('analytics:dashboard_metrics');
        Cache::forget('analytics:applications_chart');
        Cache::forget('analytics:jobs_by_category');
    }
}
