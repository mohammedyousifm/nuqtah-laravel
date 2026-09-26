<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['value', 'prefix', 'suffix', 'label_ar', 'label_en', 'icon', 'is_published', 'sort_order'])]
class Statistic extends Model
{
    use HasTranslations, Publishable;

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'value' => 'integer'];
    }

    public function display(): string
    {
        return ($this->prefix ?? '').$this->value.($this->suffix ?? '');
    }
}
