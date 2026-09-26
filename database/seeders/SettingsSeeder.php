<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Support\MediaService;
use App\Support\Settings;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(MediaService $media): void
    {
        $ogImage = $media->importFile(database_path('seeders/assets/og-image.png'), [
            'title' => 'صورة المشاركة الافتراضية',
            'alt_ar' => 'نقطة ويب — تصميم وتطوير مواقع إلكترونية احترافية',
            'alt_en' => 'Nuqtah Web — professional website design and development',
        ]);

        $values = [
            'general' => [
                'site_name_ar' => 'نقطة ويب',
                'site_name_en' => 'Nuqtah Web',
                'tagline_ar' => 'شركة سعودية متخصصة في تصميم وتطوير المواقع والمتاجر الإلكترونية والحلول الرقمية.',
                'tagline_en' => 'A Saudi company specialised in websites, online stores and digital solutions.',
                'footer_about_ar' => 'نحوّل أفكارك إلى مواقع إلكترونية احترافية تعكس هويتك وتساعدك على جذب عملاء جدد وتحقيق أهدافك الرقمية.',
                'footer_about_en' => 'We turn your ideas into professional websites that reflect your identity, attract new customers and help you reach your digital goals.',
                'copyright_ar' => '',
                'copyright_en' => '',
                'logo_id' => null,
                'favicon_id' => null,
                'default_locale' => 'ar',
                'timezone' => 'Asia/Riyadh',
            ],
            'contact' => [
                'email' => 'mohammed@nuqtahweb.com',
                'phone' => '+966 54 053 9883',
                'whatsapp' => '+966 54 053 9883',
                'address_ar' => '',
                'address_en' => '',
                'response_time_ar' => 'نرد خلال ساعات عبر واتساب',
                'response_time_en' => 'We reply within hours on WhatsApp',
                'notify_email' => 'mohammed@nuqtahweb.com',
            ],
            'seo' => [
                'seo_title_ar' => 'نقطة ويب | تصميم وتطوير مواقع إلكترونية احترافية في السعودية',
                'seo_title_en' => 'Nuqtah Web | Professional Website Design & Development in Saudi Arabia',
                'seo_description_ar' => 'نقطة ويب متخصصة في تصميم وتطوير المواقع والمتاجر الإلكترونية والهوية الرقمية وحلول التسويق الرقمي للشركات في السعودية.',
                'seo_description_en' => 'Nuqtah Web designs and develops websites, online stores, digital identities and digital marketing solutions for businesses in Saudi Arabia.',
                'og_image_id' => $ogImage->id,
                'site_url' => 'https://nuqtahweb.com',
            ],
            'analytics' => [
                'google_analytics_id' => '',
                'google_tag_manager_id' => '',
            ],
        ];

        foreach ($values as $group => $settings) {
            // Keep the list of keys in sync with the dashboard's settings form.
            SiteSetting::putMany(array_intersect_key($settings, Settings::DEFAULTS[$group]), $group);
        }

        foreach ([
            ['instagram', '@nuqtahweb', 'https://www.instagram.com/nuqtahweb'],
            ['facebook', 'Nuqtah Web', 'https://www.facebook.com/nuqtahweb'],
            ['tiktok', '@nuqtahweb', 'https://www.tiktok.com/@nuqtahweb'],
            ['whatsapp', '+966 54 053 9883', 'https://wa.me/966540539883'],
        ] as $i => [$platform, $label, $url]) {
            SocialLink::create(['platform' => $platform, 'label' => $label, 'url' => $url, 'sort_order' => $i + 1]);
        }
    }
}
