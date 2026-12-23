<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampusProfile extends Model
{
    use HasFactory;
    use HasMediaUrl;

    public const SECTIONS = [
        'hero' => 'Hero Slider Beranda',
        'rector_welcome' => 'Sambutan Rektor',
        'about' => 'Profil & Sejarah Kampus',
        'vision' => 'Visi Institusi',
        'mission' => 'Misi Institusi',
        'contact' => 'Informasi Kontak',
        'system_link' => 'Tautan Sistem Informasi',
    ];

    protected $fillable = [
        'section',
        'key_name',
        'title',
        'subtitle',
        'content',
        'person_name',
        'person_role',
        'image_path',
        'button_text',
        'button_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOfSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section);
    }

    public function sectionLabel(): string
    {
        return self::SECTIONS[$this->section] ?? ucfirst($this->section);
    }
}
