<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'practice_sites' => PracticeSite::count(),
            'total_capacity' => (int) PracticeSite::where('is_active', true)->sum('student_capacity'),
            'study_programs' => StudyProgram::count(),
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'facilities' => Facility::count(),
            'users' => User::count(),
        ];

        $recentPracticeSites = PracticeSite::with('studyProgram')
            ->latest()
            ->take(5)
            ->get();

        $recentNews = News::with('author')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPracticeSites', 'recentNews'));
    }
}
