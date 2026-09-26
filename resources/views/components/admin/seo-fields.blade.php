{{--
    SEO fields bound to the `seo` array of components using the ManagesSeo trait, with a live
    Google result preview. fallbackTitle / fallbackDescription = what the page uses when the
    SEO fields are left empty; path = the page URL path.
--}}
@props(['seo', 'fallbackTitle' => '', 'fallbackDescription' => '', 'path' => '/'])

@php
    use App\Support\Seo;

    $siteName = settings()->tr('site_name');
    $customTitle = trim((string) ($seo['title_ar'] ?? ''));
    $title = $customTitle ?: trim((string) $fallbackTitle);
    $shownTitle = $title ? (mb_strlen("{$title} | {$siteName}") <= Seo::TITLE_MAX + 5 ? "{$title} | {$siteName}" : $title) : $siteName;
    $customDescription = trim((string) ($seo['description_ar'] ?? ''));
    $description = Seo::cleanText($customDescription ?: $fallbackDescription, Seo::DESCRIPTION_MAX);
    $titleLen = mb_strlen($shownTitle);
    $descLen = mb_strlen($customDescription ?: $description);
    $meter = fn (int $len, int $min, int $max) => match (true) {
        $len === 0 => ['bg-slate-300', 'text-slate-500', 'فارغ'],
        $len < $min => ['bg-amber-400', 'text-amber-700 dark:text-amber-300', 'قصير'],
        $len > $max => ['bg-red-500', 'text-red-600 dark:text-red-400', 'طويل — سيُقتطع في جوجل'],
        default => ['bg-emerald-500', 'text-emerald-700 dark:text-emerald-300', 'مناسب'],
    };
    [$tBar, $tText, $tLabel] = $meter($titleLen, 30, Seo::TITLE_MAX);
    [$dBar, $dText, $dLabel] = $meter($descLen, 110, Seo::DESCRIPTION_MAX + 5);
    $host = parse_url(settings()->get('site_url') ?: config('app.url'), PHP_URL_HOST) ?: 'nuqtahweb.com';
@endphp

<x-admin.card title="تحسين محركات البحث (SEO)" description="اترك الحقول فارغة لاستخدام العنوان والوصف تلقائياً.">
    <div class="space-y-5">
        {{-- Google preview --}}
        <div class="rounded-xl border border-slate-200 bg-white p-4 dark:border-white/10 dark:bg-navy-950/60" dir="rtl">
            <p class="mb-2 text-xs font-semibold text-slate-500">معاينة نتيجة جوجل</p>
            <p class="truncate text-xs text-emerald-700 dark:text-emerald-400" dir="ltr">{{ $host }}{{ $path }}</p>
            <p class="mt-1 line-clamp-1 text-lg leading-snug text-[#1a0dab] dark:text-[#8ab4f8]">{{ $shownTitle }}</p>
            <p class="mt-1 line-clamp-2 text-sm text-slate-600 dark:text-slate-300">{{ $description ?: 'سيُستخدم الوصف الافتراضي للموقع.' }}</p>
            <div class="mt-3 grid gap-2 text-xs sm:grid-cols-2">
                <div>
                    <div class="flex justify-between"><span>العنوان: {{ $titleLen }} حرفاً</span><span class="{{ $tText }}">{{ $tLabel }}</span></div>
                    <div class="mt-1 h-1.5 rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full {{ $tBar }}" style="width: {{ min(100, $titleLen / Seo::TITLE_MAX * 100) }}%"></div></div>
                </div>
                <div>
                    <div class="flex justify-between"><span>الوصف: {{ $descLen }} حرفاً</span><span class="{{ $dText }}">{{ $dLabel }}</span></div>
                    <div class="mt-1 h-1.5 rounded-full bg-slate-100 dark:bg-white/10"><div class="h-full rounded-full {{ $dBar }}" style="width: {{ min(100, $descLen / Seo::DESCRIPTION_MAX * 100) }}%"></div></div>
                </div>
            </div>
        </div>

        <x-admin.bilingual label="عنوان SEO" name="seo.title" live hint="30–60 حرفاً. ضع الكلمة المفتاحية في البداية." />
        <x-admin.bilingual label="الوصف التعريفي (Meta description)" name="seo.description" textarea rows="2" live hint="110–155 حرفاً. صف الفائدة وادعُ القارئ للنقر." />
        <details class="group rounded-xl border border-slate-200 dark:border-white/10">
            <summary class="flex cursor-pointer items-center justify-between px-4 py-3 text-sm font-semibold text-ink dark:text-white">
                إعدادات متقدمة (Open Graph، Canonical، Schema)
                <x-icon name="chevron" class="size-4 rotate-90 transition-transform group-open:-rotate-90" />
            </summary>
            <div class="space-y-5 border-t border-slate-200 p-4 dark:border-white/10">
                <x-admin.bilingual label="عنوان المشاركة (OG)" name="seo.og_title" />
                <x-admin.bilingual label="وصف المشاركة (OG)" name="seo.og_description" textarea rows="2" />
                <x-admin.media-field label="صورة المشاركة (OG)" name="seo.og_image_id" :value="$seo['og_image_id'] ?? null" hint="المقاس المثالي 1200×630" />
                <x-admin.input label="الرابط الأساسي (Canonical)" name="seo.canonical_url" wire:model="seo.canonical_url" dir="ltr" placeholder="https://nuqtahweb.com/..." hint="اتركه فارغاً لاستخدام رابط الصفحة نفسها" />
                <x-admin.textarea label="بيانات Schema (JSON-LD)" name="seo.schema" wire:model="seo.schema" rows="5" dir="ltr" class="font-mono" hint="اختياري — كائن JSON صالح يضاف إلى الصفحة" />
                <x-admin.toggle label="إخفاء الصفحة من محركات البحث (noindex)" wire:model="seo.noindex" />
            </div>
        </details>
    </div>
</x-admin.card>
