@php
    $check = fn ($meta, $fallbackDescription = null) => [
        'title' => filled($meta?->title_ar),
        'description' => filled($meta?->description_ar) || filled($fallbackDescription),
        'noindex' => (bool) $meta?->noindex,
    ];
@endphp

<div>
    <x-admin.page-header title="تحسين محركات البحث (SEO)" description="عناوين وأوصاف الصفحات كما تظهر في جوجل وعند المشاركة. تُولَّد خريطة الموقع وملف robots تلقائياً.">
        <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="external" />sitemap.xml</a>
        <a href="{{ route('robots') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="external" />robots.txt</a>
        @can('update', \App\Models\SiteSetting::class)
            <a href="{{ route('admin.settings') }}#seo" class="a-btn a-btn-ghost" wire:navigate>الإعدادات الافتراضية</a>
        @endcan
    </x-admin.page-header>

    @php $severity = ['high' => ['a-badge-red', 'مهم'], 'medium' => ['a-badge-amber', 'متوسط'], 'low' => ['a-badge-blue', 'تحسين'], 'info' => ['a-badge-gray', 'للعلم']]; @endphp
    <x-admin.card title="صحة السيو" :description="$issues ? 'اقتراحات لتحسين ظهور موقعك في محركات البحث.' : null" class="mb-6">
        @if (empty($issues))
            <p class="flex items-center gap-2 font-semibold text-emerald-700 dark:text-emerald-300"><x-icon name="check-circle" />لا توجد مشاكل — المحتوى مهيأ جيداً لمحركات البحث.</p>
        @else
            <ul class="grid gap-4 lg:grid-cols-2">
                @foreach ($issues as $issue)
                    <li class="rounded-xl border border-slate-200 p-4 dark:border-white/10">
                        <p class="flex items-center justify-between gap-2">
                            <span class="font-bold text-ink dark:text-white">{{ $issue['title'] }}</span>
                            <span class="flex items-center gap-2"><span class="text-sm font-bold">{{ $issue['count'] }}</span><span class="a-badge {{ $severity[$issue['severity']][0] }}">{{ $severity[$issue['severity']][1] }}</span></span>
                        </p>
                        <p class="mt-1 text-xs">{{ $issue['hint'] }}</p>
                        <ul class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ($issue['items'] as $item)
                                <li><a href="{{ $item['url'] }}" wire:navigate class="inline-block max-w-56 truncate rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-ink hover:bg-brand-50 hover:text-brand-700 dark:bg-white/10 dark:text-slate-200">{{ $item['label'] }}</a></li>
                            @endforeach
                            @if ($issue['count'] > count($issue['items']))
                                <li class="px-1 py-1 text-xs text-slate-500">+{{ $issue['count'] - count($issue['items']) }}</li>
                            @endif
                        </ul>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-admin.card>

    <x-admin.card title="الصفحات الثابتة" :padded="false" class="mb-6">
        <div class="relative overflow-x-auto">
            <table class="a-table">
                <thead><tr><th>الصفحة</th><th class="hidden md:table-cell">عنوان SEO</th><th>الحالة</th><th class="w-24"><span class="sr-only">إجراءات</span></th></tr></thead>
                <tbody>
                    @foreach (\App\Livewire\Admin\SeoManager::ROUTE_LABELS as $key => [$label, $route])
                        @php $meta = $routes->get($key); $c = $check($meta); @endphp
                        <tr wire:key="route-{{ $key }}">
                            <td><span class="font-semibold text-ink dark:text-white">{{ $label }}</span><span class="block text-xs text-slate-500" dir="ltr">{{ parse_url(lroute($route, [], 'ar'), PHP_URL_PATH) ?: '/' }}</span></td>
                            <td class="hidden max-w-sm md:table-cell"><span class="line-clamp-1 text-sm">{{ $meta?->title_ar ?: '— يُستخدم الافتراضي —' }}</span></td>
                            <td>
                                @if ($c['noindex'])<span class="a-badge a-badge-red">noindex</span>
                                @elseif ($c['title'] && $c['description'])<span class="a-badge a-badge-green">مكتمل</span>
                                @else<span class="a-badge a-badge-amber">ناقص</span>@endif
                            </td>
                            <td class="text-end"><button type="button" class="a-btn a-btn-secondary min-h-9" wire:click="edit('{{ $key }}')">تعديل</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-admin.card>

    <div class="grid gap-6 lg:grid-cols-2 2xl:grid-cols-4">
        @foreach ([['الخدمات', $services, 'title_ar', 'admin.services.edit'], ['الأعمال', $projects, 'name_ar', 'admin.portfolio.edit'], ['المدونة', $posts, 'title_ar', 'admin.blog.edit'], ['الصفحات', $pages, 'title_ar', 'admin.pages.edit']] as [$groupTitle, $items, $titleField, $editRoute])
            <x-admin.card :title="$groupTitle" description="يُعدّل SEO من نموذج كل عنصر." :padded="false">
                <ul class="divide-y divide-slate-100 dark:divide-white/10">
                    @foreach ($items as $item)
                        @php $c = $check($item->seo, $item->short_ar ?? $item->excerpt_ar ?? null); @endphp
                        <li>
                            <a href="{{ route($editRoute, $item->id) }}" wire:navigate class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-white/5">
                                <span class="truncate text-sm font-medium text-ink dark:text-white">{{ $item->{$titleField} }}</span>
                                @if ($c['noindex'])<span class="a-badge a-badge-red">noindex</span>
                                @elseif ($c['title'])<span class="a-badge a-badge-green">مخصص</span>
                                @else<span class="a-badge a-badge-gray">تلقائي</span>@endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-admin.card>
        @endforeach
    </div>

    <x-admin.modal wire:model="showForm" :title="'SEO — '.(\App\Livewire\Admin\SeoManager::ROUTE_LABELS[$editing][0] ?? '')" size="max-w-4xl">
        <form wire:submit="save" id="seo-form" class="space-y-5">
            <x-admin.bilingual label="عنوان SEO" name="seo.title" hint="يُفضّل ألا يتجاوز 60 حرفاً" />
            <x-admin.bilingual label="الوصف التعريفي" name="seo.description" textarea rows="2" hint="يُفضّل بين 120 و155 حرفاً" />
            <x-admin.bilingual label="عنوان المشاركة (OG)" name="seo.og_title" />
            <x-admin.bilingual label="وصف المشاركة (OG)" name="seo.og_description" textarea rows="2" />
            <x-admin.media-field label="صورة المشاركة (OG)" name="seo.og_image_id" :value="$seo['og_image_id'] ?? null" hint="1200×630 — تُستخدم الصورة الافتراضية إن تُركت فارغة" />
            <x-admin.input label="الرابط الأساسي (Canonical)" name="seo.canonical_url" wire:model="seo.canonical_url" dir="ltr" />
            <x-admin.textarea label="بيانات Schema (JSON-LD)" name="seo.schema" wire:model="seo.schema" rows="5" dir="ltr" class="font-mono" />
            <x-admin.toggle label="إخفاء الصفحة من محركات البحث (noindex)" wire:model="seo.noindex" />
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="seo-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
