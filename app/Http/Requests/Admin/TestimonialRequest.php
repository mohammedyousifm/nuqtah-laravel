<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;

class TestimonialRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'position_ar' => ['nullable', 'string', 'max:255'],
            'position_en' => ['nullable', 'string', 'max:255'],
            'company_ar' => ['nullable', 'string', 'max:255'],
            'company_en' => ['nullable', 'string', 'max:255'],
            'body_ar' => ['required', 'string', 'max:2000'],
            'body_en' => ['nullable', 'string', 'max:2000'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'avatar_id' => ['nullable', 'integer', 'exists:media,id'],
            'logo_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_published' => ['boolean'],
        ];
    }
}
