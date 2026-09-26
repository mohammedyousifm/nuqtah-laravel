<?php

namespace App\Http\Requests\Admin;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class SocialLinkRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'platform' => ['required', Rule::in(array_keys(SocialLink::PLATFORMS))],
            'label' => ['nullable', 'string', 'max:255'],
            'url' => ['required', 'url:http,https', 'max:255'],
            'is_active' => ['boolean'],
        ];
    }
}
