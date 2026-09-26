<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['icon', 'title_ar', 'title_en', 'description_ar', 'description_en', 'image_id', 'is_published', 'sort_order'])]
class ProcessStep extends Model
{
    use HasTranslations, Publishable;

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function image(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'image_id');
    }
}
