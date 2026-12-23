<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;
    use HasMediaUrl;
    use HasUniqueSlug;

    public const DEGREE_LEVELS = ['D3', 'D4', 'S1', 'S2', 'S3'];

    public const ACCREDITATIONS = ['Unggul', 'Baik Sekali', 'Baik', 'A', 'B'];

    protected $fillable = [
        'name',
        'slug',
        'degree_level',
        'faculty',
        'accreditation',
        'head_of_program',
        'quota',
        'description',
        'career_prospects',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
