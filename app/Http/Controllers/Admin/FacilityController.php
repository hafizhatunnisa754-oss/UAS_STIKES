<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $query = Facility::query();

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(location) LIKE ?', ["%{$term}%"]);
            });
        }

        $facilities = $query->latest()->paginate(10)->withQueryString();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        $categories = Facility::CATEGORIES;

        return view('admin.facilities.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['slug'] = Facility::generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->media->upload($request->file('image'), 'facilities');
        }
        unset($validated['image']);

        Facility::create($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        $categories = Facility::CATEGORIES;

        return view('admin.facilities.edit', compact('facility', 'categories'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($facility->name !== $validated['name']) {
            $validated['slug'] = Facility::generateUniqueSlug($validated['name'], $facility->id);
        }
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->media->delete($facility->image_path);
            $validated['image_path'] = $this->media->upload($request->file('image'), 'facilities');
        }
        unset($validated['image']);

        $facility->update($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->media->delete($facility->image_path);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Fasilitas kampus berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'category' => ['required', 'string', Rule::in(Facility::CATEGORIES)],
            'location' => ['nullable', 'string', 'max:120'],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
