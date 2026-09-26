<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['section_id', 'icon', 'title_ar', 'title_en', 'sort_order'])]
class SectionItem extends Model
{
    use HasTranslations;

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }
}
