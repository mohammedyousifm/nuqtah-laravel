<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title_ar', 'title_en', 'body_ar', 'body_en', 'is_published', 'show_in_footer', 'sort_order'])]
class Page extends Model
{
    use HasSeo, HasTranslations, Publishable;

    /** Slugs that would collide with fixed routes. */
    public const RESERVED_SLUGS = ['en', 'admin', 'blog', 'about', 'services', 'portfolio', 'contact', 'up', 'livewire', 'uploads', 'build'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'show_in_footer' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
