<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;

class FaqRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'question_ar' => ['required', 'string', 'max:255'],
            'question_en' => ['nullable', 'string', 'max:255'],
            'answer_ar' => ['required', 'string', 'max:3000'],
            'answer_en' => ['nullable', 'string', 'max:3000'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'show_on_home' => ['boolean'],
            'is_published' => ['boolean'],
        ];
    }
}
