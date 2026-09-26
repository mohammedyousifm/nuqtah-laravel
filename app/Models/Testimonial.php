<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name_ar', 'name_en', 'position_ar', 'position_en', 'company_ar', 'company_en', 'body_ar', 'body_en',
    'rating', 'avatar_id', 'logo_id', 'is_published', 'sort_order',
])]
class Testimonial extends Model
{
    use HasTranslations, Publishable;

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'rating' => 'integer'];
    }

    public function avatar(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'avatar_id');
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    public function initial(): string
    {
        return mb_substr((string) $this->tr('name'), 0, 1);
    }
}
