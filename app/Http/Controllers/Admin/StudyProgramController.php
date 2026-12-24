<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $query = StudyProgram::query()->withCount('practiceSites');

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"]);
        }

        $studyPrograms = $query->orderBy('id')->paginate(10)->withQueryString();

        return view('admin.study-programs.index', compact('studyPrograms'));
    }

    public function create(): View
    {
        return view('admin.study-programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['slug'] = StudyProgram::generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->media->upload($request->file('image'), 'study-programs');
        }
        unset($validated['image']);

        StudyProgram::create($validated);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.edit', compact('studyProgram'));
    }

    public function update(Request $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($studyProgram->name !== $validated['name']) {
            $validated['slug'] = StudyProgram::generateUniqueSlug($validated['name'], $studyProgram->id);
        }
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->media->delete($studyProgram->image_path);
            $validated['image_path'] = $this->media->upload($request->file('image'), 'study-programs');
        }
        unset($validated['image']);

        $studyProgram->update($validated);

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->media->delete($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()
            ->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', 'string', Rule::in(['D3', 'D4', 'S1', 'Profesi', 'S2'])],
            'accreditation' => ['required', 'string', Rule::in(['Unggul', 'Baik Sekali', 'Baik'])],
            'graduate_title' => ['required', 'string', 'max:50'],
            'duration_semesters' => ['required', 'integer', 'min:1', 'max:14'],
            'summary' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
