<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;

class SectionRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'eyebrow_ar' => ['nullable', 'string', 'max:255'], 'eyebrow_en' => ['nullable', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'], 'title_en' => ['nullable', 'string', 'max:255'],
            'highlight_ar' => ['nullable', 'string', 'max:255'], 'highlight_en' => ['nullable', 'string', 'max:255'],
            'subtitle_ar' => ['nullable', 'string', 'max:2000'], 'subtitle_en' => ['nullable', 'string', 'max:2000'],
            'body_ar' => ['nullable', 'string', 'max:10000'], 'body_en' => ['nullable', 'string', 'max:10000'],
            'primary_text_ar' => ['nullable', 'string', 'max:255'], 'primary_text_en' => ['nullable', 'string', 'max:255'],
            'primary_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#|mailto:|tel:)/'],
            'secondary_text_ar' => ['nullable', 'string', 'max:255'], 'secondary_text_en' => ['nullable', 'string', 'max:255'],
            'secondary_url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/|#|mailto:|tel:)/'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'image2_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_visible' => ['boolean'],
        ];
    }
}
