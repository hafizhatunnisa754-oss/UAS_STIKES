<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = Facility::query()->where('is_active', true);

        if ($request->filled('kategori')) {
            $query->where('category', (string) $request->input('kategori'));
        }

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["%{$term}%"]);
            });
        }

        $facilities = $query->orderBy('id')->paginate(6)->withQueryString();
        $categories = Facility::CATEGORIES;

        return view('public.facilities.index', compact('facilities', 'categories'));
    }

    public function show(string $slug): View
    {
        $facility = Facility::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $otherFacilities = Facility::query()
            ->where('is_active', true)
            ->where('id', '!=', $facility->id)
            ->take(3)
            ->get();

        return view('public.facilities.show', compact('facility', 'otherFacilities'));
    }
}
