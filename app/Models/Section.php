<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'key', 'eyebrow_ar', 'eyebrow_en', 'title_ar', 'title_en', 'highlight_ar', 'highlight_en',
    'subtitle_ar', 'subtitle_en', 'body_ar', 'body_en',
    'primary_text_ar', 'primary_text_en', 'primary_url',
    'secondary_text_ar', 'secondary_text_en', 'secondary_url',
    'image_id', 'image2_id', 'is_visible',
])]
class Section extends Model
{
    use HasTranslations;

    protected function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function items(): HasMany
    {
        return $this->hasMany(SectionItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function image2(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image2_id');
    }

    /**
     * Title with the highlighted phrase wrapped for accent styling. Output is escaped.
     */
    public function titleHtml(string $highlightClass): string
    {
        $title = e((string) $this->tr('title'));
        $highlight = (string) $this->tr('highlight');

        if ($highlight !== '' && str_contains($title, e($highlight))) {
            return str_replace(e($highlight), '<span class="'.$highlightClass.'">'.e($highlight).'</span>', $title);
        }

        return $title;
    }

    /** All sections keyed by `key`, with items and images, cached for the request lifecycle. */
    public static function allKeyed()
    {
        return once(fn () => static::with(['items', 'image', 'image2'])->get()->keyBy('key'));
    }

    public static function get(string $key): ?self
    {
        return static::allKeyed()->get($key);
    }
}
