<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicEvent extends Model
{
    use HasFactory;
    use HasMediaUrl;
    use HasUniqueSlug;

    public const SEMESTERS = ['Ganjil', 'Genap', 'Antara'];

    public const CATEGORIES = [
        'Registrasi & KRS',
        'Perkuliahan',
        'Ujian',
        'Wisuda & Yudisium',
        'Libur Akademik',
        'Kemahasiswaan',
    ];

    protected $fillable = [
        'created_by',
        'title',
        'slug',
        'academic_year',
        'semester',
        'category',
        'start_date',
        'end_date',
        'location',
        'organizer',
        'description',
        'image_path',
        'is_highlight',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_highlight' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeForSemester(Builder $query, ?string $semester): Builder
    {
        if (filled($semester) && in_array($semester, self::SEMESTERS, true)) {
            $query->where('semester', $semester);
        }

        return $query;
    }

    public function statusKey(): string
    {
        $today = now()->startOfDay();

        if ($this->end_date->lt($today)) {
            return 'completed';
        }

        if ($this->start_date->lte($today) && $this->end_date->gte($today)) {
            return 'ongoing';
        }

        return 'upcoming';
    }

    public function statusLabel(): string
    {
        return match ($this->statusKey()) {
            'ongoing' => 'Sedang Berlangsung',
            'completed' => 'Selesai',
            default => 'Akan Datang',
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->statusKey()) {
            'ongoing' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-300',
            'completed' => 'bg-slate-100 text-slate-600 ring-1 ring-slate-300',
            default => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200',
        };
    }

    public function semesterBadgeClass(): string
    {
        return match ($this->semester) {
            'Ganjil' => 'bg-[#0B2D5C]/10 text-[#0B2D5C] ring-1 ring-[#0B2D5C]/20',
            'Genap' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
            default => 'bg-amber-50 text-amber-800 ring-1 ring-amber-300',
        };
    }

    public function formattedDateRange(): string
    {
        if ($this->start_date->isSameDay($this->end_date)) {
            return $this->start_date->translatedFormat('d M Y');
        }

        if ($this->start_date->format('Y-m') === $this->end_date->format('Y-m')) {
            return $this->start_date->format('d').' – '.$this->end_date->translatedFormat('d M Y');
        }

        return $this->start_date->translatedFormat('d M Y').' – '.$this->end_date->translatedFormat('d M Y');
    }
}
