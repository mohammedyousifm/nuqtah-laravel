<?php

namespace App\Http\Requests\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Base for dashboard form requests. The rules live in static `rulesFor()` so the same
 * validation is used by the Livewire forms (which bind to a `form.*` array) and by any
 * regular controller endpoint.
 */
abstract class AdminRequest extends FormRequest
{
    /** @return array<string, mixed> */
    abstract public static function rulesFor(?Model $model = null): array;

    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageContent();
    }

    public function rules(): array
    {
        return static::rulesFor();
    }

    public function attributes(): array
    {
        return __('admin.fields');
    }

    /** Rules keyed for a Livewire array property, e.g. "form.title_ar". */
    public static function prefixed(string $prefix, ?Model $model = null): array
    {
        return collect(static::rulesFor($model))->mapWithKeys(fn ($rule, $key) => ["{$prefix}.{$key}" => $rule])->all();
    }

    /** Arabic field names for the prefixed keys. */
    public static function prefixedAttributes(string $prefix): array
    {
        return collect(__('admin.fields'))->mapWithKeys(fn ($label, $key) => ["{$prefix}.{$key}" => $label])->all();
    }
}
