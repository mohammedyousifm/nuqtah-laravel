<?php

namespace App\Http\Requests\Admin;

use App\Support\Icons;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class StatisticRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'value' => ['required', 'integer', 'min:0', 'max:100000000'],
            'prefix' => ['nullable', 'string', 'max:10'],
            'suffix' => ['nullable', 'string', 'max:10'],
            'label_ar' => ['required', 'string', 'max:255'],
            'label_en' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', Rule::in(Icons::CHOICES)],
            'is_published' => ['boolean'],
        ];
    }
}
