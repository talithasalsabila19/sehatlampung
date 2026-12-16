<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Dataset;
use App\Models\DataSource;
use App\Models\Indicator;
use App\Models\IndicatorValue;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sources = collect([
            ['name' => 'Portal Data BPOM', 'url' => 'https://data.pom.go.id/', 'description' => 'Portal data terbuka BPOM; alamat gagal di-resolve dari lingkungan pemeriksaan pada 2026-12-16.'],
            ['name' => 'WebGIS BPOM', 'url' => 'https://gis.pom.go.id/', 'description' => 'Portal peta WebGIS BPOM.'],
            ['name' => 'BBPOM di Lampung', 'url' => 'https://lampung.pom.go.id/', 'description' => 'Portal balai dapat diakses; laporan tahunan spesifik perlu dipilih sebelum data digunakan.'],
            ['name' => 'Satu Data Lampung', 'url' => 'https://opendata.lampungprov.go.id/', 'description' => 'Portal data terbuka Pemerintah Provinsi Lampung.'],
            ['name' => 'BPS Provinsi Lampung', 'url' => 'https://lampung.bps.go.id/', 'description' => 'Publikasi dan statistik resmi Provinsi Lampung.'],
            ['name' => 'Dataset simulasi internal', 'url' => 'https://example.invalid/data-simulasi', 'description' => 'Nilai sintetis untuk demonstrasi UI; bukan data hasil pengawasan.'],
        ])->mapWithKeys(fn (array $source) => [
            $source['name'] => DataSource::updateOrCreate(['name' => $source['name']], $source + ['checked_at' => '2026-12-16']),
        ]);

        $regions = [
            ['Lampung Barat', 'kabupaten', -5.035, 104.075],
            ['Tanggamus', 'kabupaten', -5.493, 104.623],
            ['Lampung Selatan', 'kabupaten', -5.737, 105.590],
            ['Lampung Timur', 'kabupaten', -5.067, 105.542],
            ['Lampung Tengah', 'kabupaten', -4.976, 105.210],
            ['Lampung Utara', 'kabupaten', -4.825, 104.879],
            ['Way Kanan', 'kabupaten', -4.433, 104.533],
            ['Tulang Bawang', 'kabupaten', -4.489, 105.237],
            ['Pesawaran', 'kabupaten', -5.385, 105.006],
            ['Pringsewu', 'kabupaten', -5.356, 104.976],
            ['Mesuji', 'kabupaten', -3.908, 105.526],
            ['Tulang Bawang Barat', 'kabupaten', -4.351, 105.060],
            ['Pesisir Barat', 'kabupaten', -5.188, 103.938],
            ['Bandar Lampung', 'kota', -5.429, 105.262],
            ['Metro', 'kota', -5.113, 105.306],
        ];
        foreach ($regions as [$name, $type, $latitude, $longitude]) {
            Region::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'type' => $type, 'latitude' => $latitude, 'longitude' => $longitude]
            );
        }

        $categoryNames = ['Keamanan pangan', 'Obat', 'Kosmetik', 'Obat tradisional', 'Suplemen kesehatan'];
        foreach ($categoryNames as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'kind' => 'article', 'description' => 'Materi edukasi publik.']
            );
        }
        $foodCategory = Category::updateOrCreate(
            ['slug' => 'pangan-aman'],
            ['name' => 'Keamanan pangan', 'kind' => 'indicator', 'description' => 'Indikator terkait keamanan pangan.']
        );
        Category::updateOrCreate(
            ['slug' => 'keracunan-pangan'],
            ['name' => 'Kejadian keracunan pangan', 'kind' => 'indicator', 'description' => 'Data kejadian hanya ditampilkan setelah sumber dan definisinya diverifikasi.']
        );

        $articles = [
            [
                'title' => 'Kenali Cek KLIK sebelum membeli pangan olahan',
                'excerpt' => 'Empat langkah sederhana untuk menilai kemasan dan informasi produk sebelum dibeli.',
                'body' => "Cek KLIK adalah pengingat untuk memeriksa Kemasan, Label, Izin edar, dan Kedaluwarsa.\n\nPastikan kemasan tidak rusak atau terbuka. Baca label dan informasi yang tercantum, lalu gunakan kanal resmi untuk memeriksa izin edar. Periksa tanggal kedaluwarsa sebelum produk digunakan.\n\nPanduan ini bersifat edukatif dan bukan pengganti pemeriksaan resmi maupun nasihat profesional.",
            ],
            [
                'title' => 'Menyimpan pangan dengan aman di rumah',
                'excerpt' => 'Kebiasaan penyimpanan yang membantu menjaga kebersihan dan mutu pangan.',
                'body' => "Pisahkan bahan mentah dari pangan siap santap dan gunakan wadah yang bersih serta tertutup. Ikuti petunjuk penyimpanan pada label produk.\n\nCuci tangan dan peralatan sebelum menyiapkan makanan. Jika ragu terhadap kondisi produk, jangan mengandalkan tampilan atau bau saja; ikuti petunjuk keamanan dari sumber resmi.",
            ],
            [
                'title' => 'Membaca informasi obat dan kosmetik secara cermat',
                'excerpt' => 'Apa yang perlu diperiksa pada label dan sumber informasi sebelum menggunakan produk.',
                'body' => "Baca nama produk, komposisi, cara penggunaan, peringatan, identitas produsen, dan informasi izin edar pada kemasan. Gunakan hanya sesuai petunjuk dan hindari produk dengan informasi yang tidak jelas.\n\nPencarian legalitas pada situs ini tidak terhubung ke basis data BPOM. Selalu lakukan pemeriksaan mandiri melalui tautan resmi yang tersedia pada halaman Cek Produk.",
            ],
        ];
        foreach ($articles as $index => $articleData) {
            Article::updateOrCreate(
                ['slug' => Str::slug($articleData['title'])],
                [
                    ...$articleData,
                    'category_id' => Category::where('slug', 'keamanan-pangan')->value('id'),
                    'status' => 'published',
                    'published_at' => now()->subDays($index + 2),
                ]
            );
        }

        $dataset = Dataset::updateOrCreate(
            ['slug' => 'contoh-data-dashboard'],
            [
                'data_source_id' => $sources['Dataset simulasi internal']->id,
                'title' => 'DATA SIMULASI — contoh dashboard',
                'description' => 'Angka sintetis untuk menguji tampilan. Bukan hasil pengawasan, tidak dapat dijadikan rujukan kebijakan atau keputusan kesehatan.',
                'year' => 2025,
                'is_simulated' => true,
                'status' => 'published',
            ]
        );

        $sampleIndicators = [
            ['kode-sampel-simulasi', 'Contoh jumlah sampel pangan', 'Contoh jumlah sampel pada ilustrasi dashboard; bukan hasil pengujian.', 'sampel'],
            ['kode-sarana-simulasi', 'Contoh sarana diperiksa', 'Contoh jumlah sarana pada ilustrasi dashboard; bukan hasil pemeriksaan.', 'sarana'],
        ];
        foreach ($sampleIndicators as [$code, $name, $definition, $unit]) {
            $indicator = Indicator::updateOrCreate(
                ['code' => $code],
                ['dataset_id' => $dataset->id, 'category_id' => $foodCategory->id, 'name' => $name, 'definition' => $definition, 'unit' => $unit, 'aggregation' => 'sum']
            );

            foreach (['bandar-lampung' => 2024, 'metro' => 2025] as $regionSlug => $year) {
                IndicatorValue::updateOrCreate(
                    ['indicator_id' => $indicator->id, 'region_id' => Region::where('slug', $regionSlug)->value('id')],
                    [
                        'dataset_id' => $dataset->id,
                        'data_source_id' => $sources['Dataset simulasi internal']->id,
                        'period_start' => "{$year}-01-01",
                        'period_end' => "{$year}-12-31",
                        'value' => $indicator->code === 'kode-sampel-simulasi' ? 42 : 18,
                        'unit' => $unit,
                        'definition' => $definition,
                        'verification_status' => 'simulated',
                    ]
                );
            }
        }
    }
}
