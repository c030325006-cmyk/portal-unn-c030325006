<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $programs = StudyProgram::query()
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('faculty', "%{$q}%")
                        ->orWhereLike('degree_level', "%{$q}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs', 'q'));
    }

    public function create(): View
    {
        $program = new StudyProgram([
            'degree_level' => 'S1',
            'accreditation' => 'Unggul',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        return view('admin.study-programs.form', [
            'program' => $program,
            'degrees' => StudyProgram::DEGREE_LEVELS,
            'accreditations' => StudyProgram::ACCREDITATIONS,
        ]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        StudyProgram::create($this->prepareAttributes($request));

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', [
            'program' => $studyProgram,
            'degrees' => StudyProgram::DEGREE_LEVELS,
            'accreditations' => StudyProgram::ACCREDITATIONS,
        ]);
    }

    public function update(StoreStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $studyProgram->update($this->prepareAttributes($request, $studyProgram));

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->deleteStoredFile($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function prepareAttributes(StoreStudyProgramRequest $request, ?StudyProgram $existing = null): array
    {
        $data = $request->safe()->only([
            'name',
            'degree_level',
            'faculty',
            'accreditation',
            'head_of_program',
            'quota',
            'description',
            'career_prospects',
        ]);

        $data['slug'] = StudyProgram::generateUniqueSlug(
            $data['name'],
            $request->input('slug'),
            $existing?->id
        );
        $data['sort_order'] = (int) $request->input('sort_order', 0);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            if ($existing) {
                $this->deleteStoredFile($existing->image_path);
            }
            $data['image_path'] = $request->file('image')->store('study-programs', config('filesystems.default'));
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
