<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $metrics = [
            'events_total' => AcademicEvent::count(),
            'events_ganjil' => AcademicEvent::where('semester', 'Ganjil')->count(),
            'events_genap' => AcademicEvent::where('semester', 'Genap')->count(),
            'events_antara' => AcademicEvent::where('semester', 'Antara')->count(),
            'news_published' => Post::news()->published()->count(),
            'announcements_published' => Post::announcements()->published()->count(),
            'programs_active' => StudyProgram::active()->count(),
            'facilities_active' => Facility::active()->count(),
            'users_total' => $user->isAdmin() ? User::count() : null,
        ];

        $upcomingEvents = AcademicEvent::query()
            ->orderBy('start_date')
            ->take(6)
            ->get();

        $recentPosts = Post::with('author')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('user', 'metrics', 'upcomingEvents', 'recentPosts'));
    }
}
