<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Category;
use App\Models\Dataset;
use App\Models\DataSource;
use App\Models\Feedback;
use App\Models\Indicator;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class AdminResources
{
    public static function get(string $name): array
    {
        $resources = [
            'articles' => [
                'title' => 'Artikel',
                'model' => Article::class,
                'search' => ['title', 'slug'],
                'columns' => ['title' => 'Judul', 'status' => 'Status', 'published_at' => 'Terbit'],
                'fields' => [
                    'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    'category_id' => ['label' => 'Kategori', 'type' => 'select', 'source' => 'categories', 'rules' => 'nullable|exists:categories,id'],
                    'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rules' => 'nullable|string|max:500'],
                    'body' => ['label' => 'Isi artikel', 'type' => 'textarea', 'rules' => 'required|string'],
                    'cover_image_url' => ['label' => 'URL gambar sampul', 'type' => 'url', 'rules' => 'nullable|url|starts_with:http://,https://|max:2048'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Terbit'], 'rules' => 'required|in:draft,published'],
                    'published_at' => ['label' => 'Waktu terbit', 'type' => 'datetime-local', 'rules' => 'nullable|date'],
                ],
            ],
            'categories' => [
                'title' => 'Kategori',
                'model' => Category::class,
                'search' => ['name', 'slug'],
                'columns' => ['name' => 'Nama', 'kind' => 'Jenis', 'is_active' => 'Aktif'],
                'fields' => [
                    'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
                    'kind' => ['label' => 'Jenis', 'type' => 'select', 'options' => ['article' => 'Artikel', 'indicator' => 'Indikator'], 'rules' => 'required|in:article,indicator'],
                    'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|string|max:2000'],
                    'is_active' => ['label' => 'Aktif', 'type' => 'boolean', 'rules' => 'boolean'],
                ],
            ],
            'datasets' => [
                'title' => 'Dataset',
                'model' => Dataset::class,
                'search' => ['title', 'slug'],
                'columns' => ['title' => 'Nama dataset', 'year' => 'Tahun', 'status' => 'Status', 'is_simulated' => 'Jenis data'],
                'fields' => [
                    'title' => ['label' => 'Nama dataset', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    'data_source_id' => ['label' => 'Sumber data', 'type' => 'select', 'source' => 'sources', 'rules' => 'nullable|exists:data_sources,id'],
                    'description' => ['label' => 'Deskripsi dan cakupan', 'type' => 'textarea', 'rules' => 'nullable|string|max:5000'],
                    'year' => ['label' => 'Tahun', 'type' => 'number', 'rules' => 'nullable|integer|min:2000|max:2100'],
                    'is_simulated' => ['label' => 'Data simulasi', 'type' => 'boolean', 'rules' => 'boolean'],
                    'status' => ['label' => 'Status publikasi', 'type' => 'select', 'options' => ['draft' => 'Draft', 'published' => 'Terbit'], 'rules' => 'required|in:draft,published'],
                ],
            ],
            'indicators' => [
                'title' => 'Indikator',
                'model' => Indicator::class,
                'search' => ['name', 'code'],
                'columns' => ['name' => 'Indikator', 'code' => 'Kode', 'unit' => 'Satuan'],
                'fields' => [
                    'dataset_id' => ['label' => 'Dataset', 'type' => 'select', 'source' => 'datasets', 'rules' => 'required|exists:datasets,id'],
                    'category_id' => ['label' => 'Kategori', 'type' => 'select', 'source' => 'indicator_categories', 'rules' => 'nullable|exists:categories,id'],
                    'code' => ['label' => 'Kode indikator', 'type' => 'text', 'rules' => 'required|string|max:80', 'unique' => ['indicators', 'code']],
                    'name' => ['label' => 'Nama indikator', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    'definition' => ['label' => 'Definisi', 'type' => 'textarea', 'rules' => 'required|string|max:5000'],
                    'unit' => ['label' => 'Satuan', 'type' => 'text', 'rules' => 'required|string|max:80'],
                    'aggregation' => ['label' => 'Agregasi grafik', 'type' => 'select', 'options' => ['sum' => 'Jumlah', 'avg' => 'Rata-rata'], 'rules' => 'required|in:sum,avg'],
                ],
            ],
            'regions' => [
                'title' => 'Kabupaten/kota',
                'model' => Region::class,
                'search' => ['name', 'slug', 'code'],
                'columns' => ['name' => 'Wilayah', 'type' => 'Jenis', 'code' => 'Kode'],
                'fields' => [
                    'name' => ['label' => 'Nama wilayah', 'type' => 'text', 'rules' => 'required|string|max:160'],
                    'slug' => ['label' => 'Slug', 'type' => 'text', 'rules' => 'nullable|string|max:180'],
                    'type' => ['label' => 'Jenis', 'type' => 'select', 'options' => ['kabupaten' => 'Kabupaten', 'kota' => 'Kota'], 'rules' => 'required|in:kabupaten,kota'],
                    'code' => ['label' => 'Kode wilayah (opsional)', 'type' => 'text', 'rules' => 'nullable|string|max:12', 'unique' => ['regions', 'code']],
                    'latitude' => ['label' => 'Latitude representatif', 'type' => 'number', 'rules' => 'nullable|numeric|between:-90,90'],
                    'longitude' => ['label' => 'Longitude representatif', 'type' => 'number', 'rules' => 'nullable|numeric|between:-180,180'],
                ],
            ],
            'sources' => [
                'title' => 'Sumber data',
                'model' => DataSource::class,
                'search' => ['name', 'url'],
                'columns' => ['name' => 'Nama sumber', 'url' => 'URL', 'checked_at' => 'Dicek'],
                'fields' => [
                    'name' => ['label' => 'Nama sumber', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    'url' => ['label' => 'URL', 'type' => 'url', 'rules' => 'required|url|starts_with:http://,https://|max:2048'],
                    'description' => ['label' => 'Catatan sumber', 'type' => 'textarea', 'rules' => 'nullable|string|max:5000'],
                    'license' => ['label' => 'Lisensi / ketentuan penggunaan', 'type' => 'text', 'rules' => 'nullable|string|max:255'],
                    'checked_at' => ['label' => 'Terakhir diperiksa', 'type' => 'date', 'rules' => 'nullable|date'],
                ],
            ],
            'admins' => [
                'title' => 'Admin',
                'model' => User::class,
                'search' => ['name', 'email'],
                'columns' => ['name' => 'Nama', 'email' => 'Email', 'is_admin' => 'Hak akses'],
                'fields' => [
                    'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|string|max:255'],
                    'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'required|email|max:254', 'unique' => ['users', 'email']],
                    'password' => ['label' => 'Password (min. 12 karakter)', 'type' => 'password', 'rules' => 'required|string|min:12'],
                    'is_admin' => ['label' => 'Admin aktif', 'type' => 'boolean', 'rules' => 'boolean'],
                ],
            ],
            'feedbacks' => [
                'title' => 'Masukan website',
                'model' => Feedback::class,
                'search' => ['subject', 'email', 'message'],
                'columns' => ['subject' => 'Subjek', 'email' => 'Email', 'status' => 'Status'],
                'fields' => [
                    'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'nullable|string|max:120'],
                    'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:254'],
                    'subject' => ['label' => 'Subjek', 'type' => 'text', 'rules' => 'required|string|max:180'],
                    'message' => ['label' => 'Pesan', 'type' => 'textarea', 'rules' => 'required|string|max:5000'],
                    'status' => ['label' => 'Status', 'type' => 'select', 'options' => ['new' => 'Baru', 'reviewed' => 'Ditinjau', 'closed' => 'Selesai'], 'rules' => 'required|in:new,reviewed,closed'],
                ],
            ],
        ];

        if (! isset($resources[$name])) {
            throw new NotFoundHttpException('Sumber daya admin tidak ditemukan.');
        }

        return $resources[$name];
    }

    /**
     * @return class-string<Model>
     */
    public static function modelClass(array $definition): string
    {
        return $definition['model'];
    }
}
