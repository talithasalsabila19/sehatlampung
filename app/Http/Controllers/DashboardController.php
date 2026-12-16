<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Indicator;
use App\Models\IndicatorValue;
use App\Models\Region;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'region' => ['nullable', 'integer', 'exists:regions,id'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'indicator' => ['nullable', 'integer', 'exists:indicators,id'],
        ]);
        $query = $this->filteredValues($filters);
        $values = (clone $query)->with(['indicator', 'region', 'source', 'dataset'])->latest('period_start')->paginate(10)->withQueryString();
        $selectedIndicator = isset($filters['indicator'])
            ? Indicator::find($filters['indicator'])
            : Indicator::query()->whereHas('dataset', fn ($dataset) => $dataset->where('status', 'published'))->orderBy('name')->first();

        $yearExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y', period_start)"
            : 'YEAR(period_start)';
        $chartRows = $selectedIndicator
            ? (clone $this->filteredValues($filters))
                ->where('indicator_id', $selectedIndicator->id)
                ->selectRaw($yearExpression.' as year, '.($selectedIndicator->aggregation === 'avg' ? 'AVG(value)' : 'SUM(value)').' as total')
                ->groupByRaw($yearExpression)
                ->orderBy('year')
                ->get()
            : collect();

        $summary = [
            'observations' => (clone $query)->count(),
            'regions' => (clone $query)->distinct('region_id')->count('region_id'),
            'sources' => (clone $query)->distinct('data_source_id')->count('data_source_id'),
        ];

        return view('pages.dashboard', [
            'values' => $values,
            'regions' => Region::query()->orderBy('name')->get(),
            'categories' => Category::query()->where('kind', 'indicator')->where('is_active', true)->orderBy('name')->get(),
            'indicators' => Indicator::query()->whereHas('dataset', fn ($dataset) => $dataset->where('status', 'published'))->orderBy('name')->get(),
            'summary' => $summary,
            'selectedIndicator' => $selectedIndicator,
            'chartLabels' => $chartRows->pluck('year')->values(),
            'chartValues' => $chartRows->pluck('total')->values(),
            'hasSimulation' => (clone $query)->whereHas('dataset', fn ($dataset) => $dataset->where('is_simulated', true))->exists(),
            'poisoningDataAvailable' => IndicatorValue::query()
                ->whereIn('verification_status', ['verified', 'simulated'])
                ->whereHas('dataset', fn ($dataset) => $dataset->where('status', 'published'))
                ->whereHas('indicator.category', fn ($category) => $category->where('slug', 'keracunan-pangan'))
                ->exists(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'region' => ['nullable', 'integer', 'exists:regions,id'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'indicator' => ['nullable', 'integer', 'exists:indicators,id'],
        ]);
        $rows = $this->filteredValues($filters)->with(['indicator', 'region', 'source', 'dataset'])->orderBy('period_start');

        return response()->streamDownload(function () use ($rows): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['periode_mulai', 'periode_selesai', 'wilayah', 'indikator', 'nilai', 'satuan', 'definisi', 'sumber', 'url_sumber', 'status_verifikasi', 'label_data']);
            foreach ($rows->cursor() as $row) {
                fputcsv($output, [
                    $row->period_start->toDateString(),
                    $row->period_end->toDateString(),
                    $this->csvSafe($row->region->name),
                    $this->csvSafe($row->indicator->name),
                    $row->value,
                    $this->csvSafe($row->unit),
                    $this->csvSafe($row->definition),
                    $this->csvSafe($row->source->name),
                    $this->csvSafe($row->source->url),
                    $this->csvSafe($row->verification_status),
                    $this->csvSafe($row->dataset->is_simulated ? 'DATA SIMULASI' : 'DATA SUMBER'),
                ]);
            }
            fclose($output);
        }, 'sehat-lampung-data.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function map(Request $request): View
    {
        $filters = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
        ]);
        $query = $this->filteredValues($filters);
        $regionValues = (clone $query)
            ->select('region_id', DB::raw('COUNT(*) as value_count'))
            ->groupBy('region_id')
            ->pluck('value_count', 'region_id');
        $regions = Region::query()->whereNotNull('latitude')->whereNotNull('longitude')->orderBy('name')->get();

        return view('pages.map', [
            'regions' => $regions,
            'regionValues' => $regionValues,
            'categories' => Category::query()->where('kind', 'indicator')->where('is_active', true)->orderBy('name')->get(),
            'filters' => $filters,
            'hasData' => $regionValues->isNotEmpty(),
            'hasSimulation' => (clone $query)->whereHas('dataset', fn ($dataset) => $dataset->where('is_simulated', true))->exists(),
        ]);
    }

    private function filteredValues(array $filters): Builder
    {
        return IndicatorValue::query()
            ->whereIn('verification_status', ['verified', 'simulated'])
            ->whereHas('dataset', fn ($dataset) => $dataset->where('status', 'published'))
            ->when(isset($filters['year']), fn ($query) => $query->whereYear('period_start', $filters['year']))
            ->when(isset($filters['region']), fn ($query) => $query->where('region_id', $filters['region']))
            ->when(isset($filters['category']), fn ($query) => $query->whereHas(
                'indicator',
                fn ($indicator) => $indicator->where('category_id', $filters['category'])
            ))
            ->when(isset($filters['indicator']), fn ($query) => $query->where('indicator_id', $filters['indicator']));
    }

    private function csvSafe(string $value): string
    {
        return preg_match('/^[\s\x00-\x1f]*[=+\-@]/u', $value) === 1 ? "'".$value : $value;
    }
}
