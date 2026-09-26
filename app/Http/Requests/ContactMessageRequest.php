<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validation for the public contact form (used by App\Livewire\Site\ContactForm).
 */
class ContactMessageRequest extends FormRequest
{
    /** Local Saudi (05…) or international numbers, 8–15 digits after removing spaces/dashes. */
    public const PHONE_PATTERN = '/^(?:\+|00)?[0-9\s\-()]{8,20}$/';

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return static::rulesFor(static::serviceOptions());
    }

    /** @return array<int, string> */
    public static function serviceOptions(): array
    {
        return [...Service::published()->pluck('slug')->all(), 'consultation', 'other'];
    }

    /**
     * @param  array<int, string>  $services
     * @return array<string, mixed>
     */
    public static function rulesFor(array $services): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'phone' => ['required', 'string', 'max:20', 'regex:'.self::PHONE_PATTERN],
            'email' => ['nullable', 'email', 'max:120'],
            'service' => ['required', Rule::in($services)],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public static function customMessages(): array
    {
        return [
            'phone.regex' => __('site.form.phone_invalid'),
            'service.required' => __('validation.required', ['attribute' => __('site.form.service')]),
        ];
    }

    /** @return array<string, string> */
    public static function attributeNames(): array
    {
        return [
            'name' => __('site.form.name'),
            'phone' => __('site.form.phone'),
            'email' => __('site.form.email'),
            'service' => __('site.form.service'),
            'message' => __('site.form.message'),
        ];
    }

    public function messages(): array
    {
        return static::customMessages();
    }

    public function attributes(): array
    {
        return static::attributeNames();
    }
}
