<?php

namespace App\Http\Requests\Admin;

use App\Support\Icons;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ServiceRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', 'lowercase', Rule::unique('services', 'slug')->ignore($model)],
            'icon' => ['required', Rule::in(Icons::CHOICES)],
            'short_ar' => ['nullable', 'string', 'max:500'],
            'short_en' => ['nullable', 'string', 'max:500'],
            'description_ar' => ['nullable', 'string', 'max:50000'],
            'description_en' => ['nullable', 'string', 'max:50000'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }
}
