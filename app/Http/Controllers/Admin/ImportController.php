<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\ImportHistory;
use App\Models\Indicator;
use App\Models\IndicatorValue;
use App\Models\Region;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use RuntimeException;

class ImportController extends Controller
{
    public function index(): View
    {
        return view('admin.imports.index', [
            'datasets' => Dataset::query()->orderBy('title')->get(),
            'imports' => ImportHistory::query()->with(['user', 'dataset'])->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'dataset_id' => ['required', 'integer', 'exists:datasets,id'],
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ]);
        $file = $request->file('file');
        $path = $file->store('imports', 'local');
        $history = ImportHistory::create([
            'user_id' => $request->user()->id,
            'dataset_id' => $validated['dataset_id'],
            'filename' => basename($file->getClientOriginalName()),
            'file_path' => $path,
            'status' => 'processing',
        ]);
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            throw new RuntimeException('Berkas CSV yang diunggah tidak dapat dibaca.');
        }

        $header = fgetcsv($handle, 0, ',', '"', '\\');
        $expected = ['indicator_code', 'region_slug', 'source_id', 'period_start', 'period_end', 'value', 'unit', 'definition', 'verification_status'];
        if ($header === false) {
            fclose($handle);
            $history->update(['status' => 'failed', 'errors' => ['Baris header CSV tidak ditemukan.']]);

            return back()->withErrors(['file' => 'CSV kosong. Tidak ada baris header.']);
        }
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);
        $header = array_map(fn ($column) => trim((string) $column), $header);
        if ($header !== $expected) {
            fclose($handle);
            $history->update(['status' => 'failed', 'errors' => ['Header wajib: '.implode(', ', $expected)]]);

            return back()->withErrors(['file' => 'Susunan header tidak sesuai format yang diwajibkan.']);
        }

        $errors = [];
        $rowsTotal = 0;
        $rowsImported = 0;
        $datasetId = (int) $validated['dataset_id'];

        DB::transaction(function () use ($handle, $expected, $history, $datasetId, &$errors, &$rowsTotal, &$rowsImported): void {
            while (($cells = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
                if ($cells === [null]) {
                    continue;
                }
                $rowsTotal++;
                if ($rowsTotal > 10000) {
                    $errors[] = 'Batas 10.000 baris per berkas telah tercapai.';
                    break;
                }

                $line = $rowsTotal + 1;
                if (count($cells) !== count($expected)) {
                    $errors[] = "Baris {$line}: jumlah kolom tidak sesuai.";

                    continue;
                }
                $row = array_combine($expected, array_map(fn ($cell) => trim((string) $cell), $cells));
                $validator = Validator::make($row, [
                    'indicator_code' => ['required', 'string', 'max:80'],
                    'region_slug' => ['required', 'string', 'max:180'],
                    'source_id' => ['required', 'integer', 'exists:data_sources,id'],
                    'period_start' => ['required', 'date'],
                    'period_end' => ['required', 'date', 'after_or_equal:period_start'],
                    'value' => ['required', 'numeric', 'between:-99999999999999,99999999999999'],
                    'unit' => ['required', 'string', 'max:80'],
                    'definition' => ['required', 'string', 'max:5000'],
                    'verification_status' => ['required', 'in:verified,unverified'],
                ]);
                $indicator = Indicator::query()->where('code', $row['indicator_code'] ?? '')->where('dataset_id', $datasetId)->first();
                $region = Region::query()->where('slug', $row['region_slug'] ?? '')->first();
                if ($validator->fails() || ! $indicator || ! $region) {
                    $details = $validator->errors()->all();
                    if (! $indicator) {
                        $details[] = 'Indikator tidak ditemukan pada dataset terpilih.';
                    }
                    if (! $region) {
                        $details[] = 'Slug kabupaten/kota tidak ditemukan.';
                    }
                    $errors[] = "Baris {$line}: ".implode(' ', array_unique($details));

                    continue;
                }

                IndicatorValue::create([
                    'dataset_id' => $datasetId,
                    'indicator_id' => $indicator->id,
                    'region_id' => $region->id,
                    'data_source_id' => (int) $row['source_id'],
                    'import_history_id' => $history->id,
                    'period_start' => $row['period_start'],
                    'period_end' => $row['period_end'],
                    'value' => $row['value'],
                    'unit' => $row['unit'],
                    'definition' => $row['definition'],
                    'verification_status' => $row['verification_status'],
                ]);
                $rowsImported++;
            }
        });
        fclose($handle);

        $status = $rowsImported === 0 ? 'failed' : ($errors === [] ? 'completed' : 'partial');
        $history->update([
            'status' => $status,
            'rows_total' => min($rowsTotal, 10000),
            'rows_imported' => $rowsImported,
            'rows_failed' => max(0, $rowsTotal - $rowsImported),
            'errors' => $errors === [] ? null : array_slice($errors, 0, 100),
        ]);

        return redirect()->route('admin.imports.index')->with(
            $status === 'failed' ? 'error' : 'success',
            "Impor {$status}: {$rowsImported} baris berhasil, ".max(0, $rowsTotal - $rowsImported).' baris bermasalah.'
        );
    }
}
