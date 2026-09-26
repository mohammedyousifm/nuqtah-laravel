<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PortfolioProjectRequest extends AdminRequest
{
    public static function rulesFor(?Model $model = null): array
    {
        return [
            'name_ar' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', 'lowercase', Rule::unique('portfolio_projects', 'slug')->ignore($model)],
            'portfolio_category_id' => ['nullable', 'integer', 'exists:portfolio_categories,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'short_ar' => ['nullable', 'string', 'max:500'],
            'short_en' => ['nullable', 'string', 'max:500'],
            'description_ar' => ['nullable', 'string', 'max:50000'],
            'description_en' => ['nullable', 'string', 'max:50000'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url:http,https', 'max:255'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ];
    }
}
