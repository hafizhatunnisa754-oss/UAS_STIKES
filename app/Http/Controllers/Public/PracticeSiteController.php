<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PracticeSiteController extends Controller
{
    public function index(Request $request): View
    {
        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $query = PracticeSite::query()
            ->with('studyProgram')
            ->where('is_active', true);

        if ($request->filled('prodi')) {
            $prodiFilter = (string) $request->input('prodi');
            if (is_numeric($prodiFilter)) {
                $query->where('study_program_id', (int) $prodiFilter);
            } else {
                $query->whereHas('studyProgram', fn ($q) => $q->where('slug', $prodiFilter));
            }
        }

        if ($request->filled('tipe')) {
            $query->where('facility_type', (string) $request->input('tipe'));
        }

        if ($request->filled('q')) {
            $term = mb_strtolower(trim((string) $request->input('q')));
            $query->where(function ($sub) use ($term) {
                $sub->whereRaw('LOWER(name) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(city) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(clinical_units) LIKE ?', ["%{$term}%"]);
            });
        }

        $totalFilteredSites = (clone $query)->count();
        $totalFilteredCapacity = (int) (clone $query)->sum('student_capacity');

        $practiceSites = $query
            ->orderBy('study_program_id')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $facilityTypes = PracticeSite::FACILITY_TYPES;

        return view('public.practice-sites.index', compact(
            'practiceSites',
            'studyPrograms',
            'facilityTypes',
            'totalFilteredSites',
            'totalFilteredCapacity'
        ));
    }

    public function show(string $slug): View
    {
        $practiceSite = PracticeSite::query()
            ->with('studyProgram')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedSites = PracticeSite::query()
            ->with('studyProgram')
            ->where('is_active', true)
            ->where('study_program_id', $practiceSite->study_program_id)
            ->where('id', '!=', $practiceSite->id)
            ->take(3)
            ->get();

        return view('public.practice-sites.show', compact('practiceSite', 'relatedSites'));
    }
}
