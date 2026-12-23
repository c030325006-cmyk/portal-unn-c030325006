<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAcademicEventRequest;
use App\Models\AcademicEvent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AcademicEventController extends Controller
{
    public function index(Request $request): View
    {
        $semester = $request->string('semester')->trim()->toString();
        $academicYear = $request->string('tahun_akademik')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $events = AcademicEvent::with('creator')
            ->forSemester($semester)
            ->when($academicYear !== '', fn ($query) => $query->where('academic_year', $academicYear))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('title', "%{$q}%")
                        ->orWhereLike('category', "%{$q}%")
                        ->orWhereLike('location', "%{$q}%");
                });
            })
            ->orderBy('start_date')
            ->orderBy('sort_order')
            ->paginate(10)
            ->withQueryString();

        $semesterCounts = [
            'Semua' => AcademicEvent::count(),
            'Ganjil' => AcademicEvent::where('semester', 'Ganjil')->count(),
            'Genap' => AcademicEvent::where('semester', 'Genap')->count(),
            'Antara' => AcademicEvent::where('semester', 'Antara')->count(),
        ];

        $availableYears = AcademicEvent::query()
            ->select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        return view('admin.academic-events.index', compact(
            'events',
            'semester',
            'academicYear',
            'q',
            'semesterCounts',
            'availableYears',
        ));
    }

    public function create(): View
    {
        $event = new AcademicEvent([
            'academic_year' => '2026/2027',
            'semester' => 'Ganjil',
            'category' => AcademicEvent::CATEGORIES[0],
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'is_published' => true,
            'is_highlight' => false,
            'sort_order' => 0,
        ]);

        return view('admin.academic-events.form', [
            'event' => $event,
            'semesters' => AcademicEvent::SEMESTERS,
            'categories' => AcademicEvent::CATEGORIES,
        ]);
    }

    public function store(StoreAcademicEventRequest $request): RedirectResponse
    {
        $data = $this->prepareAttributes($request);
        $data['created_by'] = $request->user()?->id;

        AcademicEvent::create($data);

        return redirect()->route('admin.academic-events.index')
            ->with('success', 'Agenda Kalender Akademik berhasil ditambahkan.');
    }

    public function edit(AcademicEvent $academicEvent): View
    {
        return view('admin.academic-events.form', [
            'event' => $academicEvent,
            'semesters' => AcademicEvent::SEMESTERS,
            'categories' => AcademicEvent::CATEGORIES,
        ]);
    }

    public function update(StoreAcademicEventRequest $request, AcademicEvent $academicEvent): RedirectResponse
    {
        $data = $this->prepareAttributes($request, $academicEvent);
        $academicEvent->update($data);

        return redirect()->route('admin.academic-events.index')
            ->with('success', 'Agenda Kalender Akademik berhasil diperbarui.');
    }

    public function destroy(AcademicEvent $academicEvent): RedirectResponse
    {
        $this->deleteStoredFile($academicEvent->image_path);
        $academicEvent->delete();

        return redirect()->route('admin.academic-events.index')
            ->with('success', 'Agenda Kalender Akademik berhasil dihapus.');
    }

    private function prepareAttributes(StoreAcademicEventRequest $request, ?AcademicEvent $existing = null): array
    {
        $data = $request->safe()->only([
            'title',
            'academic_year',
            'semester',
            'category',
            'start_date',
            'end_date',
            'location',
            'organizer',
            'description',
        ]);

        $data['slug'] = AcademicEvent::generateUniqueSlug(
            $data['title'],
            $request->input('slug'),
            $existing?->id
        );
        $data['is_highlight'] = $request->boolean('is_highlight');
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) $request->input('sort_order', 0);

        if ($request->hasFile('image')) {
            if ($existing) {
                $this->deleteStoredFile($existing->image_path);
            }
            $data['image_path'] = $request->file('image')->store('academic-events', config('filesystems.default'));
        }

        return $data;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (filled($path) && ! str_starts_with($path, '/') && ! str_starts_with($path, 'http')) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
