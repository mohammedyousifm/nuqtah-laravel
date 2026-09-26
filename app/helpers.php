<?php

use App\Support\Localization;
use App\Support\Settings;

if (! function_exists('settings')) {
    function settings(): Settings
    {
        return app(Settings::class);
    }
}

if (! function_exists('lroute')) {
    /** URL of a public route in the current (or given) language. */
    function lroute(string $name, mixed $parameters = [], ?string $locale = null): string
    {
        return Localization::route($name, $parameters, $locale);
    }
}

if (! function_exists('rich_text')) {
    /** Render editor-entered Markdown safely (raw HTML is stripped). */
    function rich_text(?string $text): string
    {
        return $text ? (string) str($text)->markdown(['html_input' => 'strip', 'allow_unsafe_links' => false]) : '';
    }
}
