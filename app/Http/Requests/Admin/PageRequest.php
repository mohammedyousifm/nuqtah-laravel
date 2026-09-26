<?php

namespace App\Http\Requests\Admin;

use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PageRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', 'lowercase', Rule::notIn(Page::RESERVED_SLUGS), Rule::unique('pages', 'slug')->ignore($model)],
            'body_ar' => ['nullable', 'string', 'max:100000'],
            'body_en' => ['nullable', 'string', 'max:100000'],
            'is_published' => ['boolean'],
            'show_in_footer' => ['boolean'],
        ];
    }
}
