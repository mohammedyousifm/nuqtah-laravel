<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:190'],
            'password' => ['required', 'string', 'max:190'],
        ];
    }

    public function attributes(): array
    {
        return ['email' => __('admin.auth.email'), 'password' => __('admin.auth.password')];
    }
}
