<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;

trait HasMediaUrl
{
    public function imageUrl(string $fallback = '/images/facility-campus.svg'): string
    {
        $path = $this->image_path ?? null;

        if (! filled($path)) {
            return $fallback;
        }

        if (str_starts_with($path, '/') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk(config('filesystems.default'))->url($path);
    }
}
