<?php

namespace App\Http\Requests\Admin;

use App\Support\MediaService;
use Illuminate\Database\Eloquent\Model;

class MediaUploadRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'uploads' => ['required', 'array', 'max:20'],
            'uploads.*' => ['file', 'max:'.MediaService::MAX_UPLOAD_KB, 'mimes:jpg,jpeg,png,webp,avif,gif,svg'],
        ];
    }
}
