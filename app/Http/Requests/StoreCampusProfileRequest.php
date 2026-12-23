<?php

namespace App\Http\Requests;

use App\Models\CampusProfile;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCampusProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $profileId = $this->route('campus_profile')?->id;

        return [
            'section' => ['required', Rule::in(array_keys(CampusProfile::SECTIONS))],
            'key_name' => [
                'required',
                'string',
                'max:80',
                'alpha_dash',
                Rule::unique('campus_profiles', 'key_name')->ignore($profileId),
            ],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'person_name' => ['nullable', 'string', 'max:150'],
            'person_role' => ['nullable', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'button_text' => ['nullable', 'string', 'max:80'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
