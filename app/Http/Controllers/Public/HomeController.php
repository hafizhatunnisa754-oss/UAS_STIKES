<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\InstitutionSetting;
use App\Models\News;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $institution = InstitutionSetting::current();
        $studyPrograms = StudyProgram::query()
            ->where('is_active', true)
            ->withCount(['practiceSites' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('id')
            ->get();

        $practiceSites = PracticeSite::query()
            ->with('studyProgram')
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $latestNews = News::query()
            ->with('author')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        $announcements = Announcement::query()
            ->where('is_published', true)
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->take(4)
            ->get();

        $stats = [
            'study_programs' => $studyPrograms->count(),
            'practice_sites' => PracticeSite::query()->where('is_active', true)->count(),
            'total_capacity' => (int) PracticeSite::query()->where('is_active', true)->sum('student_capacity'),
            'facilities' => Facility::query()->where('is_active', true)->count(),
        ];

        return view('public.home', compact(
            'institution',
            'studyPrograms',
            'practiceSites',
            'latestNews',
            'announcements',
            'facilities',
            'stats'
        ));
    }
}
