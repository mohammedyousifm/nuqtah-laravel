<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasTranslations;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'blog_category_id', 'author_id', 'slug', 'title_ar', 'title_en', 'excerpt_ar', 'excerpt_en', 'body_ar', 'body_en',
    'image_id', 'is_featured', 'is_published', 'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory, HasSeo, HasTranslations;

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_published' => 'boolean', 'published_at' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Published, and not scheduled for the future. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'blog_category_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }

    public function wordCount(?string $locale = null): int
    {
        return count(preg_split('/\s+/u', trim(strip_tags((string) $this->tr('body', $locale))), -1, PREG_SPLIT_NO_EMPTY));
    }

    /** Estimated reading time in minutes (~200 words per minute). */
    public function readingMinutes(?string $locale = null): int
    {
        return max(1, (int) ceil($this->wordCount($locale) / 200));
    }

    /** Excerpt, or the start of the body when no excerpt was written. */
    public function summary(int $limit = 160): string
    {
        return (string) ($this->tr('excerpt') ?: str(strip_tags(rich_text($this->tr('body'))))->squish()->limit($limit));
    }
}
