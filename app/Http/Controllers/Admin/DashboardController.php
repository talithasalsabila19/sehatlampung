<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Dataset;
use App\Models\Feedback;
use App\Models\ImportHistory;
use App\Models\IndicatorValue;
use App\Models\Region;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'counts' => [
                'articles' => Article::query()->count(),
                'datasets' => Dataset::query()->count(),
                'values' => IndicatorValue::query()->count(),
                'regions' => Region::query()->count(),
                'feedbacks' => Feedback::query()->where('status', 'new')->count(),
            ],
            'imports' => ImportHistory::query()->with(['user', 'dataset'])->latest()->take(6)->get(),
            'feedbacks' => Feedback::query()->latest()->take(5)->get(),
        ]);
    }
}
