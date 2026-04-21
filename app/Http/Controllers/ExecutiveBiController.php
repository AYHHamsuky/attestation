<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ExecutiveBiController extends Controller
{
    public function login(): View
    {
        return view('executive.login');
    }

    public function dashboard(): View
    {
        $kpis = [
            [
                'title' => 'Total Revenue',
                'value' => '$126.4M',
                'trend' => '+4.2% vs last month',
                'trend_direction' => 'up',
            ],
            [
                'title' => 'Energy Distributed',
                'value' => '4.81 TWh',
                'trend' => '+2.7% vs last month',
                'trend_direction' => 'up',
            ],
            [
                'title' => 'Collection Efficiency',
                'value' => '94.8%',
                'trend' => '-0.6% vs last month',
                'trend_direction' => 'down',
            ],
            [
                'title' => 'Forecasted Revenue',
                'value' => '$132.7M',
                'trend' => '+5.0% expected',
                'trend_direction' => 'up',
            ],
            [
                'title' => 'Revenue Risk %',
                'value' => '6.1%',
                'trend' => '-1.4% risk delta',
                'trend_direction' => 'down',
            ],
        ];

        $regions = [
            ['name' => 'Region A', 'value' => 93],
            ['name' => 'Region B', 'value' => 88],
            ['name' => 'Region C', 'value' => 72],
            ['name' => 'Region D', 'value' => 66],
            ['name' => 'Region E', 'value' => 61],
        ];

        $insights = [
            'Region C underperformed due to collection delays',
            'Region A shows consistent forecast alignment',
            'Loss reduction programs improved collections by 1.8 points',
        ];

        return view('executive.dashboard', compact('kpis', 'regions', 'insights'));
    }

    public function forecasting(): View
    {
        $forecastKpis = [
            ['title' => 'Forecasted Revenue', 'value' => '$132.7M', 'meta' => '+8.1% projected YoY'],
            ['title' => 'Confidence Level', 'value' => '91%', 'meta' => 'Forecast confidence interval'],
            ['title' => 'Risk Index', 'value' => '0.27', 'meta' => 'Moderate operational exposure'],
        ];

        return view('executive.forecasting-overview', compact('forecastKpis'));
    }

    public function forecastDrillDown(): View
    {
        $segments = [
            ['segment' => 'Industrial', 'actual' => '$41.6M', 'forecast' => '$44.9M', 'variance' => '+7.9%'],
            ['segment' => 'Commercial', 'actual' => '$33.2M', 'forecast' => '$35.1M', 'variance' => '+5.7%'],
            ['segment' => 'Residential', 'actual' => '$28.8M', 'forecast' => '$30.6M', 'variance' => '+6.3%'],
            ['segment' => 'Public Sector', 'actual' => '$15.9M', 'forecast' => '$17.2M', 'variance' => '+8.2%'],
        ];

        return view('executive.forecast-drill-down', compact('segments'));
    }

    public function analytics(): View
    {
        $analyticsSections = [
            [
                'title' => 'YoY Performance',
                'value' => '+9.4%',
                'summary' => 'Revenue performance stayed above target in 8 of 12 months.',
            ],
            [
                'title' => 'Loss & Leakage Trends',
                'value' => '-1.9 pts',
                'summary' => 'Loss mitigation in high-density feeders is improving operating margin.',
            ],
            [
                'title' => 'Collection Efficiency',
                'value' => '94.8%',
                'summary' => 'Collections are stable with strongest gains from digital channels.',
            ],
        ];

        return view('executive.analytics-insights', compact('analyticsSections'));
    }

    public function governance(): View
    {
        $statusCards = [
            ['label' => 'System Status', 'value' => 'Healthy', 'tag' => 'ok'],
            ['label' => 'Last Data Refresh', 'value' => 'February 11, 2026 06:15 UTC', 'tag' => 'info'],
            ['label' => 'Last Model Retrain', 'value' => 'February 8, 2026', 'tag' => 'info'],
            ['label' => 'Audit Logging', 'value' => 'Enabled', 'tag' => 'ok'],
        ];

        return view('executive.governance-health', compact('statusCards'));
    }
}
