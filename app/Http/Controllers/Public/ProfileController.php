<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\InstitutionSetting;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        $institution = InstitutionSetting::current();
        $stats = [
            'study_programs' => StudyProgram::query()->where('is_active', true)->count(),
            'practice_sites' => PracticeSite::query()->where('is_active', true)->count(),
            'facilities' => Facility::query()->where('is_active', true)->count(),
            'total_capacity' => (int) PracticeSite::query()->where('is_active', true)->sum('student_capacity'),
        ];

        return view('public.profile', compact('institution', 'stats'));
    }
}
