<?php

namespace App\Support;

use App\Models\Media;
use App\Models\SiteSetting;

/**
 * Read access to the global site settings (cached). Bilingual settings use `_ar` / `_en` suffixes.
 */
class Settings
{
    /** Every editable setting with its default value, grouped as in the dashboard. */
    public const DEFAULTS = [
        'general' => [
            'site_name_ar' => 'نقطة ويب',
            'site_name_en' => 'Nuqtah Web',
            'tagline_ar' => '',
            'tagline_en' => '',
            'footer_about_ar' => '',
            'footer_about_en' => '',
            'copyright_ar' => '',
            'copyright_en' => '',
            'logo_id' => null,
            'favicon_id' => null,
            'default_locale' => 'ar',
            'timezone' => 'Asia/Riyadh',
        ],
        'contact' => [
            'email' => '',
            'phone' => '',
            'whatsapp' => '',
            'address_ar' => '',
            'address_en' => '',
            'response_time_ar' => '',
            'response_time_en' => '',
            'notify_email' => '',
        ],
        'seo' => [
            'seo_title_ar' => '',
            'seo_title_en' => '',
            'seo_description_ar' => '',
            'seo_description_en' => '',
            'og_image_id' => null,
            'site_url' => '',
        ],
        'analytics' => [
            'google_analytics_id' => '',
            'google_tag_manager_id' => '',
            'google_site_verification' => '',
            'bing_site_verification' => '',
        ],
    ];

    public function get(string $key, mixed $default = null): mixed
    {
        $value = SiteSetting::allCached()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    /** Localised value with Arabic fallback. */
    public function tr(string $key, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();

        return $this->get("{$key}_{$locale}") ?? $this->get("{$key}_ar");
    }

    public function media(string $key): ?Media
    {
        $id = $this->get($key);

        return $id ? once(fn () => Media::find($id)) : null;
    }

    /** Digits-only WhatsApp number, e.g. 966540539883. */
    public function whatsappNumber(): string
    {
        return preg_replace('/\D/', '', (string) $this->get('whatsapp', $this->get('phone', '')));
    }

    public function whatsappUrl(?string $text = null): string
    {
        return 'https://wa.me/'.$this->whatsappNumber().($text ? '?text='.rawurlencode($text) : '');
    }

    public function phoneHref(): string
    {
        return 'tel:+'.preg_replace('/\D/', '', (string) $this->get('phone'));
    }
}
