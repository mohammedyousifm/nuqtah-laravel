<?php

namespace App\Models\Concerns;

/**
 * Bilingual columns are stored side by side as `{field}_ar` / `{field}_en`.
 * Arabic is the source language, so an empty English value falls back to Arabic.
 */
trait HasTranslations
{
    public function tr(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute("{$field}_{$locale}");

        if (blank($value) && $locale !== 'ar') {
            $value = $this->getAttribute("{$field}_ar");
        }

        return $value;
    }
}
