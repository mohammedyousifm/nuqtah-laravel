<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;

class SeoRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'title_ar' => ['nullable', 'string', 'max:255'], 'title_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:500'], 'description_en' => ['nullable', 'string', 'max:500'],
            'og_title_ar' => ['nullable', 'string', 'max:255'], 'og_title_en' => ['nullable', 'string', 'max:255'],
            'og_description_ar' => ['nullable', 'string', 'max:500'], 'og_description_en' => ['nullable', 'string', 'max:500'],
            'og_image_id' => ['nullable', 'integer', 'exists:media,id'],
            'canonical_url' => ['nullable', 'url:http,https', 'max:255'],
            'noindex' => ['boolean'],
            'schema' => ['nullable', 'json', 'max:20000'],
        ];
    }
}
