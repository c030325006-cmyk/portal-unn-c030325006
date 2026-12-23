<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $degree = $request->string('jenjang')->trim()->toString();
        $faculty = $request->string('fakultas')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $programs = StudyProgram::active()
            ->when($degree !== '', fn ($query) => $query->where('degree_level', $degree))
            ->when($faculty !== '', fn ($query) => $query->where('faculty', $faculty))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('name', "%{$q}%")
                        ->orWhereLike('faculty', "%{$q}%")
                        ->orWhereLike('description', "%{$q}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(6)
            ->withQueryString();

        $faculties = StudyProgram::active()
            ->select('faculty')
            ->distinct()
            ->orderBy('faculty')
            ->pluck('faculty');

        $degrees = StudyProgram::DEGREE_LEVELS;

        return view('public.study-programs.index', compact(
            'programs',
            'degree',
            'faculty',
            'q',
            'faculties',
            'degrees',
        ));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::active()->where('slug', $slug)->firstOrFail();

        $otherPrograms = StudyProgram::active()
            ->where('id', '!=', $program->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('public.study-programs.show', compact('program', 'otherPrograms'));
    }
}
