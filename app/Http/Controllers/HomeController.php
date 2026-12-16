<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Dataset;
use App\Models\Feedback;
use App\Models\IndicatorValue;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $latestArticles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.home', [
            'latestArticles' => $latestArticles,
            'regionCount' => Region::query()->count(),
            'datasetCount' => Dataset::query()->where('status', 'published')->count(),
            'valueCount' => IndicatorValue::query()
                ->whereIn('verification_status', ['verified', 'simulated'])
                ->whereHas('dataset', fn ($query) => $query->where('status', 'published'))
                ->count(),
            'hasSimulation' => Dataset::query()->where('is_simulated', true)->exists(),
        ]);
    }

    public function feedback(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:254'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        Feedback::create($data);

        return back()->with('success', 'Masukan tersimpan pada layanan website independen ini.');
    }
}
