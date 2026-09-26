<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\SiteSetting;
use App\Support\Settings as SiteSettings;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('إعدادات الموقع')]
class Settings extends Component
{
    use Toasts, WithMediaFields;

    public array $settings = [];

    public function mount(): void
    {
        $this->authorize('update', SiteSetting::class);
        $stored = SiteSetting::allCached();
        foreach (SiteSettings::DEFAULTS as $group => $keys) {
            foreach ($keys as $key => $default) {
                $this->settings[$key] = $stored[$key] ?? $default;
            }
        }
    }

    protected function mediaFields(): array
    {
        return ['settings.logo_id' => false, 'settings.favicon_id' => false, 'settings.og_image_id' => false];
    }

    protected function rules(): array
    {
        $text = ['nullable', 'string', 'max:255'];
        $long = ['nullable', 'string', 'max:1000'];
        $media = ['nullable', 'integer', 'exists:media,id'];

        return [
            'settings.site_name_ar' => ['required', 'string', 'max:100'], 'settings.site_name_en' => ['nullable', 'string', 'max:100'],
            'settings.tagline_ar' => $long, 'settings.tagline_en' => $long,
            'settings.footer_about_ar' => $long, 'settings.footer_about_en' => $long,
            'settings.copyright_ar' => $text, 'settings.copyright_en' => $text,
            'settings.logo_id' => $media, 'settings.favicon_id' => $media,
            'settings.default_locale' => ['required', 'in:ar,en'],
            'settings.timezone' => ['required', 'timezone:all'],
            'settings.email' => ['nullable', 'email', 'max:190'],
            'settings.phone' => ['nullable', 'string', 'max:30', 'regex:/^[+\d\s\-()]+$/'],
            'settings.whatsapp' => ['nullable', 'string', 'max:30', 'regex:/^[+\d\s\-()]+$/'],
            'settings.address_ar' => $text, 'settings.address_en' => $text,
            'settings.response_time_ar' => $text, 'settings.response_time_en' => $text,
            'settings.notify_email' => ['nullable', 'email', 'max:190'],
            'settings.seo_title_ar' => $text, 'settings.seo_title_en' => $text,
            'settings.seo_description_ar' => ['nullable', 'string', 'max:500'], 'settings.seo_description_en' => ['nullable', 'string', 'max:500'],
            'settings.og_image_id' => $media,
            'settings.site_url' => ['nullable', 'url:http,https', 'max:255'],
            'settings.google_analytics_id' => ['nullable', 'string', 'max:30', 'regex:/^(G|UA)-[A-Z0-9-]+$/i'],
            'settings.google_tag_manager_id' => ['nullable', 'string', 'max:30', 'regex:/^GTM-[A-Z0-9]+$/i'],
            'settings.google_site_verification' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'settings.bing_site_verification' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_\-]+$/'],
        ];
    }

    public function save(): void
    {
        $this->authorize('update', SiteSetting::class);
        $this->validate($this->rules(), [
            'settings.google_analytics_id.regex' => 'معرف Google Analytics يبدأ بـ G- مثل G-XXXXXXX.',
            'settings.google_tag_manager_id.regex' => 'معرف Tag Manager يبدأ بـ GTM- مثل GTM-XXXXXX.',
            'settings.google_site_verification.regex' => 'انسخ قيمة content فقط من وسم التحقق، بدون الوسم نفسه.',
            'settings.bing_site_verification.regex' => 'انسخ قيمة content فقط من وسم التحقق، بدون الوسم نفسه.',
        ], [
            'settings.site_name_ar' => 'اسم الموقع (عربي)', 'settings.email' => 'البريد الإلكتروني', 'settings.phone' => 'الهاتف',
            'settings.whatsapp' => 'واتساب', 'settings.timezone' => 'المنطقة الزمنية',
            'settings.notify_email' => 'بريد الإشعارات', 'settings.site_url' => 'رابط الموقع',
        ]);

        foreach (SiteSettings::DEFAULTS as $group => $keys) {
            SiteSetting::putMany(array_map(fn ($v) => $v === '' ? null : $v, array_intersect_key($this->settings, $keys)), $group);
        }

        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }
}
