<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dataset;
use App\Models\DataSource;
use App\Support\AdminResources;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View
    {
        $definition = AdminResources::get($resource);
        $model = AdminResources::modelClass($definition);
        $query = $model::query();

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim().'%';
            $query->where(function ($search) use ($definition, $term): void {
                foreach ($definition['search'] as $column) {
                    $search->orWhere($column, 'like', $term);
                }
            });
        }

        return view('admin.resources.index', [
            'resource' => $resource,
            'definition' => $definition,
            'records' => $query->latest()->paginate(12)->withQueryString(),
        ]);
    }

    public function create(string $resource): View
    {
        return $this->form($resource);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $definition = AdminResources::get($resource);
        $attributes = $this->validatedAttributes($request, $definition, $resource);

        if ($resource === 'admins') {
            $attributes['is_admin'] = $request->boolean('is_admin');
        }

        if (in_array($resource, ['categories', 'datasets', 'articles', 'regions'], true)) {
            $attributes = $this->withUniqueSlug($attributes, $definition, $resource);
        }
        if ($resource === 'articles') {
            $attributes['author_id'] = $request->user()->id;
            if ($attributes['status'] === 'published' && empty($attributes['published_at'])) {
                $attributes['published_at'] = now();
            }
        }

        $model = AdminResources::modelClass($definition)::create($attributes);

        return redirect()->route('admin.resources.edit', [$resource, $model->getKey()])
            ->with('success', $definition['title'].' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $record): View
    {
        $definition = AdminResources::get($resource);
        $model = AdminResources::modelClass($definition);

        return $this->form($resource, $model::findOrFail($record));
    }

    public function update(Request $request, string $resource, int $record): RedirectResponse
    {
        $definition = AdminResources::get($resource);
        $modelClass = AdminResources::modelClass($definition);
        $model = $modelClass::findOrFail($record);
        $attributes = $this->validatedAttributes($request, $definition, $resource, $model);

        if ($resource === 'admins') {
            $attributes['is_admin'] = $request->boolean('is_admin');
            if ($model->is($request->user()) && ! $attributes['is_admin']) {
                return back()->withErrors(['is_admin' => 'Admin yang sedang digunakan tidak dapat menonaktifkan aksesnya sendiri.'])->withInput();
            }
            if (empty($attributes['password'])) {
                unset($attributes['password']);
            }
        }

        if (in_array($resource, ['categories', 'datasets', 'articles', 'regions'], true)) {
            $attributes = $this->withUniqueSlug($attributes, $definition, $resource, $model);
        }
        if ($resource === 'articles' && $attributes['status'] === 'published' && empty($attributes['published_at'])) {
            $attributes['published_at'] = now();
        }

        $model->update($attributes);

        return redirect()->route('admin.resources.edit', [$resource, $model->getKey()])
            ->with('success', $definition['title'].' berhasil diperbarui.');
    }

    public function destroy(Request $request, string $resource, int $record): RedirectResponse
    {
        $definition = AdminResources::get($resource);
        $model = AdminResources::modelClass($definition)::findOrFail($record);

        if ($resource === 'admins' && $model->is($request->user())) {
            return back()->withErrors(['resource' => 'Akun yang sedang digunakan tidak dapat dihapus.']);
        }

        $model->delete();

        return redirect()->route('admin.resources.index', $resource)->with('success', $definition['title'].' berhasil dihapus.');
    }

    private function form(string $resource, ?Model $record = null): View
    {
        $definition = AdminResources::get($resource);
        $options = [];

        foreach ($definition['fields'] as $name => $field) {
            if (! isset($field['source'])) {
                continue;
            }

            $options[$name] = match ($field['source']) {
                'categories' => Category::query()->where('kind', 'article')->orderBy('name')->pluck('name', 'id'),
                'indicator_categories' => Category::query()->where('kind', 'indicator')->orderBy('name')->pluck('name', 'id'),
                'datasets' => Dataset::query()->orderBy('title')->pluck('title', 'id'),
                'sources' => DataSource::query()->orderBy('name')->pluck('name', 'id'),
                default => collect(),
            };
        }

        return view('admin.resources.form', compact('resource', 'definition', 'record', 'options'));
    }

    private function validatedAttributes(Request $request, array $definition, string $resource, ?Model $record = null): array
    {
        $rules = [];
        foreach ($definition['fields'] as $name => $field) {
            $rule = $field['rules'];
            if ($resource === 'admins' && $name === 'password' && $record) {
                $rule = 'nullable|string|min:12';
            }

            $rules[$name] = explode('|', $rule);
            if (isset($field['unique'])) {
                [$table, $column] = $field['unique'];
                $rules[$name][] = Rule::unique($table, $column)->ignore($record?->getKey());
            }
        }

        $attributes = $request->validate($rules);
        foreach ($definition['fields'] as $name => $field) {
            if (($field['type'] ?? null) === 'boolean') {
                $attributes[$name] = $request->boolean($name);
            }
        }

        return Arr::only($attributes, array_keys($definition['fields']));
    }

    private function withUniqueSlug(array $attributes, array $definition, string $resource, ?Model $record = null): array
    {
        if (! array_key_exists('slug', $definition['fields'])) {
            return $attributes;
        }

        $nameField = $resource === 'articles' || $resource === 'datasets' ? 'title' : 'name';
        $slug = Str::slug($attributes['slug'] ?: $attributes[$nameField]);
        $model = AdminResources::modelClass($definition);
        $candidate = $slug;
        $suffix = 2;

        while ($model::query()->where('slug', $candidate)->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))->exists()) {
            $candidate = $slug.'-'.$suffix++;
        }

        $attributes['slug'] = $candidate;

        return $attributes;
    }
}
