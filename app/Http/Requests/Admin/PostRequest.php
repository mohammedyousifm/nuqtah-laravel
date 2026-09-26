<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PostRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', 'lowercase', Rule::notIn(['feed', 'category']), Rule::unique('posts', 'slug')->ignore($model)],
            'blog_category_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
            'excerpt_ar' => ['nullable', 'string', 'max:500'],
            'excerpt_en' => ['nullable', 'string', 'max:500'],
            'body_ar' => ['required', 'string', 'max:100000'],
            'body_en' => ['nullable', 'string', 'max:100000'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
