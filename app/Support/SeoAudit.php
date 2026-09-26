<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Media;
use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\SeoMetadata;
use App\Models\Service;

/**
 * Finds content that weakens SEO: missing descriptions, missing English translations,
 * images without alt text, over-long titles, hidden pages.
 */
class SeoAudit
{
    /**
     * @return array<int, array{severity: string, title: string, hint: string, items: array<int, array{label: string, url: string}>}>
     */
    public static function run(): array
    {
        $issues = [];
        $content = collect()
            ->merge(Service::with('seo')->get()->map(fn ($m) => [$m, $m->title_ar, $m->title_en, $m->short_ar, route('admin.services.edit', $m->id)]))
            ->merge(PortfolioProject::with('seo')->get()->map(fn ($m) => [$m, $m->name_ar, $m->name_en, $m->short_ar, route('admin.portfolio.edit', $m->id)]))
            ->merge(Post::with('seo')->get()->map(fn ($m) => [$m, $m->title_ar, $m->title_en, $m->excerpt_ar ?: $m->body_ar, route('admin.blog.edit', $m->id)]))
            ->merge(Page::with('seo')->get()->map(fn ($m) => [$m, $m->title_ar, $m->title_en, $m->body_ar, route('admin.pages.edit', $m->id)]));

        $noDescription = $content->filter(fn ($c) => blank($c[0]->seo?->description_ar) && blank($c[3]));
        $issues[] = self::issue('high', 'صفحات بدون وصف', 'بدون وصف يختار جوجل نصاً عشوائياً من الصفحة. أضف وصفاً مختصراً أو وصف SEO.', $noDescription);

        $noEnglish = $content->filter(fn ($c) => blank($c[2]));
        $issues[] = self::issue('medium', 'بدون ترجمة إنجليزية', 'تظهر النسخة الإنجليزية بالنص العربي، مما يضعف الظهور في نتائج البحث الإنجليزية.', $noEnglish);

        $longTitles = $content->filter(fn ($c) => mb_strlen((string) ($c[0]->seo?->title_ar ?: $c[1])) > Seo::TITLE_MAX);
        $issues[] = self::issue('low', 'عناوين طويلة (أكثر من 60 حرفاً)', 'سيُقتطع العنوان في نتائج جوجل. اكتب عنوان SEO أقصر.', $longTitles);

        $shortDescriptions = $content->filter(fn ($c) => ($d = $c[0]->seo?->description_ar) && mb_strlen($d) < 70);
        $issues[] = self::issue('low', 'أوصاف SEO قصيرة جداً', 'الوصف المثالي بين 110 و155 حرفاً.', $shortDescriptions);

        $noCover = Post::whereNull('image_id')->get()->map(fn ($p) => [$p, $p->title_ar, null, null, route('admin.blog.edit', $p->id)]);
        $issues[] = self::issue('medium', 'مقالات بدون صورة غلاف', 'الصورة تظهر عند المشاركة وفي نتائج Discover، وتحسّن معدل النقر.', $noCover);

        $noAlt = Media::where('mime_type', 'like', 'image/%')->where(fn ($q) => $q->whereNull('alt_ar')->orWhere('alt_ar', ''))->latest('id')->get();
        $issues[] = [
            'severity' => 'medium',
            'title' => 'صور بدون نص بديل (alt)',
            'hint' => 'النص البديل يساعد جوجل على فهم الصورة ويظهرها في بحث الصور. أضفه من مكتبة الوسائط.',
            'count' => $noAlt->count(),
            'items' => [['label' => 'عرض الصور بدون نص بديل', 'url' => route('admin.media', ['missing' => 1])]],
        ];

        $hidden = SeoMetadata::where('noindex', true)->with('seoable')->get();
        $issues[] = [
            'severity' => 'info',
            'title' => 'صفحات مخفية عن محركات البحث (noindex)',
            'hint' => 'تأكد أن إخفاءها مقصود.',
            'count' => $hidden->count(),
            'items' => $hidden->take(6)->map(fn ($m) => ['label' => $m->route_key ?? ($m->seoable?->title_ar ?? $m->seoable?->name_ar ?? '—'), 'url' => route('admin.seo')])->all(),
        ];

        if (Faq::published()->count() === 0) {
            $issues[] = ['severity' => 'low', 'title' => 'لا توجد أسئلة شائعة', 'hint' => 'الأسئلة الشائعة تظهر كنتائج موسّعة في جوجل وتجيب عن استفسارات العملاء.', 'count' => 1,
                'items' => [['label' => 'إضافة أسئلة شائعة', 'url' => route('admin.faqs')]]];
        }

        return array_values(array_filter($issues, fn ($i) => $i['count'] > 0));
    }

    /** @param  \Illuminate\Support\Collection<int, array>  $rows  [model, label, …, editUrl] */
    protected static function issue(string $severity, string $title, string $hint, $rows): array
    {
        return [
            'severity' => $severity,
            'title' => $title,
            'hint' => $hint,
            'count' => $rows->count(),
            'items' => $rows->take(6)->map(fn ($c) => ['label' => $c[1], 'url' => $c[4]])->values()->all(),
        ];
    }
}
