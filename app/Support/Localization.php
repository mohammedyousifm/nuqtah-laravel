<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Arabic lives at the site root (/services), English under /en (/en/services).
 * Every public route is registered once per locale as "{locale}.{name}".
 */
class Localization
{
    public const LOCALES = ['ar' => '', 'en' => 'en'];

    public static function route(string $name, mixed $parameters = [], ?string $locale = null, bool $absolute = true): string
    {
        return route(($locale ?? app()->getLocale()).'.'.$name, $parameters, $absolute);
    }

    /** Same page in another language (falls back to that language's home page). */
    public static function switchUrl(string $locale): string
    {
        $route = request()->route();
        $name = $route?->getName();

        if ($name && preg_match('/^(ar|en)\.(.+)$/', $name, $m) && Route::has("{$locale}.{$m[2]}")) {
            $url = route("{$locale}.{$m[2]}", $route->parameters());
            $query = request()->getQueryString();

            return $query ? "{$url}?{$query}" : $url;
        }

        return route("{$locale}.home");
    }

    public static function dir(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'ar' ? 'rtl' : 'ltr';
    }

    public static function other(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'ar' ? 'en' : 'ar';
    }
}
