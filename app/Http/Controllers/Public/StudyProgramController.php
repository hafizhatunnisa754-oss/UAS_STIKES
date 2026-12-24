<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(): View
    {
        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->withCount(['practiceSites' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('id')
            ->paginate(6);

        return view('public.programs.index', compact('studyPrograms'));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $practiceSites = $program->practiceSites()
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(6);

        return view('public.programs.show', compact('program', 'practiceSites'));
    }
}
