<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicContentController extends Controller
{
    public function education(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'exists:categories,slug'],
        ]);
        $articles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->with('category')
            ->when(isset($filters['q']), function ($query) use ($filters): void {
                $term = '%'.trim($filters['q']).'%';
                $query->where(fn ($search) => $search->where('title', 'like', $term)
                    ->orWhere('excerpt', 'like', $term)
                    ->orWhere('body', 'like', $term));
            })
            ->when(isset($filters['category']), fn ($query) => $query->whereHas(
                'category',
                fn ($category) => $category->where('slug', $filters['category'])
            ))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('pages.education', [
            'articles' => $articles,
            'categories' => Category::query()->where('kind', 'article')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function article(string $slug): View
    {
        $article = Article::query()
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->with(['category', 'author'])
            ->firstOrFail();

        return view('pages.article', compact('article'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function productCheck(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:160']]);

        return view('pages.product-check', compact('filters'));
    }

    public function help(): View
    {
        return view('pages.help');
    }
}
