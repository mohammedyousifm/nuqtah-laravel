<?php

namespace App\Http\Requests\Admin;

use App\Support\Icons;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ProcessStepRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_ar' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'icon' => ['required', Rule::in(Icons::CHOICES)],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_published' => ['boolean'],
        ];
    }
}
