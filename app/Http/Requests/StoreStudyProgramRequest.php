<?php

namespace App\Http\Requests;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $programId = $this->route('study_program')?->id;

        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('study_programs', 'slug')->ignore($programId),
            ],
            'degree_level' => ['required', Rule::in(StudyProgram::DEGREE_LEVELS)],
            'faculty' => ['required', 'string', 'max:120'],
            'accreditation' => ['required', Rule::in(StudyProgram::ACCREDITATIONS)],
            'head_of_program' => ['nullable', 'string', 'max:150'],
            'quota' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'description' => ['required', 'string', 'min:20'],
            'career_prospects' => ['nullable', 'string', 'max:1500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
