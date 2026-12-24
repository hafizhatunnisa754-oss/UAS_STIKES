<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $query = News::query()->with('author');

        if ($request->filled('status')) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(category) LIKE ?', ["%{$term}%"]);
            });
        }

        $newsItems = $query->latest()->paginate(10)->withQueryString();

        return view('admin.news.index', compact('newsItems'));
    }

    public function create(): View
    {
        $categories = News::CATEGORIES;

        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = News::generateUniqueSlug($validated['title']);
        $validated['published_at'] = $validated['status'] === 'published'
            ? ($validated['published_at'] ?? now())
            : null;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->media->upload($request->file('image'), 'news');
        }
        unset($validated['image']);

        News::create($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita kampus berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        $categories = News::CATEGORIES;

        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($news->title !== $validated['title']) {
            $validated['slug'] = News::generateUniqueSlug($validated['title'], $news->id);
        }

        if ($validated['status'] === 'published' && ! $news->published_at) {
            $validated['published_at'] = $validated['published_at'] ?? now();
        } elseif ($validated['status'] === 'draft') {
            $validated['published_at'] = null;
        }

        if ($request->hasFile('image')) {
            $this->media->delete($news->image_path);
            $validated['image_path'] = $this->media->upload($request->file('image'), 'news');
        }
        unset($validated['image']);

        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita kampus berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->media->delete($news->image_path);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita kampus berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', Rule::in(News::CATEGORIES)],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'string', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }
}
