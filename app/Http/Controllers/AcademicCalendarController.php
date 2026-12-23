<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $semester = $request->string('semester')->trim()->toString();
        $academicYear = $request->string('tahun_akademik')->trim()->toString();
        $category = $request->string('kategori')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $basePublished = AcademicEvent::published()
            ->when($academicYear !== '', fn ($query) => $query->where('academic_year', $academicYear));

        $semesterCounts = [
            'Semua' => (clone $basePublished)->count(),
            'Ganjil' => (clone $basePublished)->where('semester', 'Ganjil')->count(),
            'Genap' => (clone $basePublished)->where('semester', 'Genap')->count(),
            'Antara' => (clone $basePublished)->where('semester', 'Antara')->count(),
        ];

        $events = AcademicEvent::published()
            ->forSemester($semester)
            ->when($academicYear !== '', fn ($query) => $query->where('academic_year', $academicYear))
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('title', "%{$q}%")
                        ->orWhereLike('description', "%{$q}%")
                        ->orWhereLike('category', "%{$q}%")
                        ->orWhereLike('location', "%{$q}%");
                });
            })
            ->orderBy('start_date')
            ->orderBy('sort_order')
            ->paginate(8)
            ->withQueryString();

        $availableYears = AcademicEvent::published()
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        $categories = AcademicEvent::CATEGORIES;

        return view('public.academic-calendar.index', compact(
            'events',
            'semester',
            'academicYear',
            'category',
            'q',
            'semesterCounts',
            'availableYears',
            'categories',
        ));
    }

    public function show(string $slug): View
    {
        $event = AcademicEvent::published()
            ->with('creator')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedEvents = AcademicEvent::published()
            ->where('semester', $event->semester)
            ->where('id', '!=', $event->id)
            ->orderBy('start_date')
            ->take(4)
            ->get();

        return view('public.academic-calendar.show', compact('event', 'relatedEvents'));
    }
}
