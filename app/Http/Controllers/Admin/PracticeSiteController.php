<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Services\MediaStorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PracticeSiteController extends Controller
{
    public function __construct(private readonly MediaStorageService $media) {}

    public function index(Request $request): View
    {
        $studyPrograms = StudyProgram::orderBy('id')->get();
        $facilityTypes = PracticeSite::FACILITY_TYPES;

        $query = PracticeSite::query()->with('studyProgram');

        if ($request->filled('prodi')) {
            $query->where('study_program_id', (int) $request->input('prodi'));
        }

        if ($request->filled('tipe')) {
            $query->where('facility_type', (string) $request->input('tipe'));
        }

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(city) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(mou_number) LIKE ?', ["%{$term}%"]);
            });
        }

        $practiceSites = $query->latest()->paginate(10)->withQueryString();

        return view('admin.practice-sites.index', compact('practiceSites', 'studyPrograms', 'facilityTypes'));
    }

    public function create(): View
    {
        $studyPrograms = StudyProgram::orderBy('id')->get();
        $facilityTypes = PracticeSite::FACILITY_TYPES;

        return view('admin.practice-sites.create', compact('studyPrograms', 'facilityTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        $validated['slug'] = PracticeSite::generateUniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $validated['image_path'] = $this->media->upload($request->file('image'), 'practice-sites');
        }
        unset($validated['image']);

        PracticeSite::create($validated);

        return redirect()
            ->route('admin.practice-sites.index')
            ->with('success', 'Data lahan praktik klinik berhasil ditambahkan.');
    }

    public function edit(PracticeSite $practiceSite): View
    {
        $studyPrograms = StudyProgram::orderBy('id')->get();
        $facilityTypes = PracticeSite::FACILITY_TYPES;

        return view('admin.practice-sites.edit', compact('practiceSite', 'studyPrograms', 'facilityTypes'));
    }

    public function update(Request $request, PracticeSite $practiceSite): RedirectResponse
    {
        $validated = $this->validateData($request);

        if ($practiceSite->name !== $validated['name']) {
            $validated['slug'] = PracticeSite::generateUniqueSlug($validated['name'], $practiceSite->id);
        }
        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->media->delete($practiceSite->image_path);
            $validated['image_path'] = $this->media->upload($request->file('image'), 'practice-sites');
        }
        unset($validated['image']);

        $practiceSite->update($validated);

        return redirect()
            ->route('admin.practice-sites.index')
            ->with('success', 'Data lahan praktik klinik berhasil diperbarui.');
    }

    public function destroy(PracticeSite $practiceSite): RedirectResponse
    {
        $this->media->delete($practiceSite->image_path);
        $practiceSite->delete();

        return redirect()
            ->route('admin.practice-sites.index')
            ->with('success', 'Data lahan praktik klinik berhasil dihapus.');
    }

    protected function validateData(Request $request): array
    {
        return $request->validate([
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'name' => ['required', 'string', 'max:180'],
            'facility_type' => ['required', 'string', Rule::in(PracticeSite::FACILITY_TYPES)],
            'accreditation_level' => ['nullable', 'string', 'max:60'],
            'city' => ['required', 'string', 'max:100'],
            'address' => ['required', 'string'],
            'student_capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'mou_number' => ['nullable', 'string', 'max:100'],
            'mou_valid_until' => ['nullable', 'date'],
            'clinical_units' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
