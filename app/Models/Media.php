<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['disk', 'path', 'variants', 'original_name', 'mime_type', 'size', 'width', 'height', 'title', 'alt_ar', 'alt_en', 'uploaded_by'])]
class Media extends Model
{
    protected function casts(): array
    {
        return ['variants' => 'array'];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function url(?string $path = null): string
    {
        return asset(ltrim(Storage::disk($this->disk)->url($path ?? $this->path), '/'));
    }

    /** Smallest variant at least $width wide (falls back to the main file). */
    public function urlFor(int $width): string
    {
        foreach ($this->sortedVariants() as $w => $path) {
            if ($w >= $width) {
                return $this->url($path);
            }
        }

        return $this->url();
    }

    public function srcset(): ?string
    {
        $variants = $this->sortedVariants();
        if (! $variants) {
            return null;
        }

        $parts = collect($variants)->map(fn ($path, $w) => $this->url($path)." {$w}w");
        if ($this->width && ! isset($variants[$this->width])) {
            $parts->push($this->url()." {$this->width}w");
        }

        return $parts->implode(', ');
    }

    public function alt(?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return (string) ($this->{"alt_{$locale}"} ?: $this->alt_ar ?: '');
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isSvg(): bool
    {
        return $this->mime_type === 'image/svg+xml';
    }

    public function humanSize(): string
    {
        $size = $this->size;
        foreach (['B', 'KB', 'MB', 'GB'] as $unit) {
            if ($size < 1024) {
                return round($size, 1).' '.$unit;
            }
            $size /= 1024;
        }

        return round($size, 1).' TB';
    }

    /** @return array<int, string> width => path, ascending */
    protected function sortedVariants(): array
    {
        $variants = $this->variants ?? [];
        ksort($variants);

        return $variants;
    }
}
