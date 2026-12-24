<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::query()
            ->with('author')
            ->where('status', 'published');

        if ($request->filled('kategori')) {
            $query->where('category', (string) $request->input('kategori'));
        }

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(excerpt) LIKE ?', ["%{$term}%"]);
            });
        }

        $newsItems = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = News::CATEGORIES;

        return view('public.news.index', compact('newsItems', 'categories'));
    }

    public function show(string $slug): View
    {
        $news = News::query()
            ->with('author')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedNews = News::query()
            ->where('status', 'published')
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('news', 'relatedNews'));
    }
}
