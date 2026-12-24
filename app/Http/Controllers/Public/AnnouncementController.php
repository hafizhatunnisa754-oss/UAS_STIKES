<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::query()
            ->with('author')
            ->where('is_published', true);

        if ($request->filled('kategori')) {
            $query->where('category', (string) $request->input('kategori'));
        }

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(content) LIKE ?', ["%{$term}%"]);
            });
        }

        $announcements = $query
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = Announcement::CATEGORIES;

        return view('public.announcements.index', compact('announcements', 'categories'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->with('author')
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $recentAnnouncements = Announcement::query()
            ->where('is_published', true)
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('public.announcements.show', compact('announcement', 'recentAnnouncements'));
    }
}
