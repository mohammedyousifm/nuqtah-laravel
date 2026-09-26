<?php

namespace App\Support;

/**
 * Which fields each editable page block exposes in the dashboard, and how they are labelled.
 */
class SectionConfig
{
    public const SECTIONS = [
        'hero' => [
            'title' => 'الواجهة الرئيسية (Hero)',
            'description' => 'أول ما يراه الزائر في الصفحة الرئيسية.',
            'fields' => ['eyebrow', 'title', 'highlight', 'subtitle', 'primary', 'secondary', 'visible'],
            'images' => ['image_id' => ['صورة الخلفية — الشاشات الكبيرة', 'تظهر خلف النص على الشاشات من 1200px. يُفضّل صورة عريضة (2:1) مساحتها اليمنى فارغة وداكنة.'],
                         'image2_id' => ['صورة الجوال والتابلت (اختيارية)', 'تظهر أسفل النص على الشاشات الصغيرة. إن تُركت فارغة تُستخدم صورة الخلفية.']],
            'items' => 'النقاط أسفل الأزرار',
            'labels' => ['subtitle' => 'النص التعريفي'],
        ],
        'about' => [
            'title' => 'من نحن',
            'description' => 'قسم التعريف بالشركة في الرئيسية وصفحة من نحن.',
            'fields' => ['eyebrow', 'title', 'highlight', 'body', 'primary', 'badge', 'visible'],
            'images' => ['image_id' => ['الصورة الرئيسية', 'يُفضّل صورة أفقية 4:3.'], 'image2_id' => ['الصورة الثانوية المتداخلة', 'يُفضّل صورة عمودية 4:5.']],
            'items' => 'المميزات',
            'labels' => ['body' => 'النص (افصل بين الفقرات بسطر فارغ)', 'primary' => 'زر الدعوة'],
        ],
        'services_intro' => ['title' => 'مقدمة قسم الخدمات', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
        'process_intro' => ['title' => 'مقدمة قسم كيف نعمل', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
        'portfolio_intro' => ['title' => 'مقدمة قسم الأعمال', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
        'testimonials_intro' => ['title' => 'مقدمة قسم آراء العملاء', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
        'blog_intro' => ['title' => 'مقدمة قسم المدونة', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
        'faq_intro' => ['title' => 'مقدمة قسم الأسئلة الشائعة', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
        'cta' => [
            'title' => 'قسم الدعوة لاتخاذ إجراء (CTA)',
            'description' => 'البانر الداكن قبل قسم التواصل.',
            'fields' => ['title', 'highlight', 'subtitle', 'primary', 'secondary', 'visible'],
            'images' => ['image_id' => ['صورة الخلفية', 'تظهر بشفافية خلف النص.']],
        ],
        'contact' => ['title' => 'مقدمة قسم التواصل', 'fields' => ['eyebrow', 'title', 'highlight', 'subtitle']],
    ];

    public static function get(string $key): ?array
    {
        return self::SECTIONS[$key] ?? null;
    }

    public static function label(string $key, string $field, string $default): string
    {
        return self::SECTIONS[$key]['labels'][$field] ?? $default;
    }
}
