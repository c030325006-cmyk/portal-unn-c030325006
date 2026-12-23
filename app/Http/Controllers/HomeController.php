<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\CampusProfile;
use App\Models\Facility;
use App\Models\Post;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profiles = CampusProfile::active()->orderBy('sort_order')->get();

        $heroes = $profiles->where('section', 'hero')->values();
        $rector = $profiles->where('section', 'rector_welcome')->first();
        $vision = $profiles->where('section', 'vision')->first();
        $missions = $profiles->where('section', 'mission')->values();

        $academicEvents = AcademicEvent::published()
            ->orderBy('start_date')
            ->orderBy('sort_order')
            ->take(9)
            ->get();

        $studyPrograms = StudyProgram::active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(6)
            ->get();

        $latestNews = Post::news()
            ->published()
            ->with('author')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $announcements = Post::activeAnnouncements()
            ->latest('published_at')
            ->latest('id')
            ->take(5)
            ->get();

        $facilities = Facility::active()
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        $stats = [
            'programs' => StudyProgram::active()->count() ?: 6,
            'events' => AcademicEvent::published()->count() ?: 12,
            'facilities' => Facility::active()->count() ?: 6,
            'students' => '32.400+',
        ];

        return view('public.home', compact(
            'heroes',
            'rector',
            'vision',
            'missions',
            'academicEvents',
            'studyPrograms',
            'latestNews',
            'announcements',
            'facilities',
            'stats',
        ));
    }

    public function profile(): View
    {
        $profiles = CampusProfile::active()->orderBy('sort_order')->get();

        $about = $profiles->where('section', 'about')->values();
        $rector = $profiles->where('section', 'rector_welcome')->first();
        $vision = $profiles->where('section', 'vision')->first();
        $missions = $profiles->where('section', 'mission')->values();

        return view('public.profile', compact('about', 'rector', 'vision', 'missions'));
    }
}
