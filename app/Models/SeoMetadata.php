<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'route_key', 'title_ar', 'title_en', 'description_ar', 'description_en',
    'og_title_ar', 'og_title_en', 'og_description_ar', 'og_description_en',
    'og_image_id', 'canonical_url', 'noindex', 'schema',
])]
class SeoMetadata extends Model
{
    use HasTranslations;

    protected $table = 'seo_metadata';

    /** Fixed (non-model) pages whose SEO is editable in the dashboard. */
    public const ROUTE_KEYS = ['home', 'about', 'services', 'portfolio', 'blog', 'contact'];

    protected function casts(): array
    {
        return ['noindex' => 'boolean', 'schema' => 'array'];
    }

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }
}
