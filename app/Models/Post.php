<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Post extends Model
{
    use HasFactory;
    use HasMediaUrl;
    use HasUniqueSlug;

    public const TYPE_NEWS = 'berita';

    public const TYPE_ANNOUNCEMENT = 'pengumuman';

    public const TYPES = [self::TYPE_NEWS, self::TYPE_ANNOUNCEMENT];

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image_path',
        'is_featured',
        'is_published',
        'published_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeNews(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_NEWS);
    }

    public function scopeAnnouncements(Builder $query): Builder
    {
        return $query->where('type', self::TYPE_ANNOUNCEMENT);
    }

    public function scopeActiveAnnouncements(Builder $query): Builder
    {
        return $query->announcements()
            ->published()
            ->where(function (Builder $q): void {
                $q->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now()->toDateString());
            });
    }

    public function typeLabel(): string
    {
        return $this->type === self::TYPE_ANNOUNCEMENT ? 'Pengumuman' : 'Berita';
    }
}
