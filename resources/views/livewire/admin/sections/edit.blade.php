@php
    use App\Support\SectionConfig;
    $has = fn ($field) => in_array($field, $config['fields'], true);
    $label = fn ($field, $default) => SectionConfig::label($key, $field, $default);
    $previewUrl = match ($key) {
        'about' => lroute('about', [], 'ar'),
        'contact' => lroute('contact', [], 'ar'),
        default => lroute('home', [], 'ar'),
    };
@endphp

<form wire:submit="save">
    <x-admin.page-header :title="$config['title']" :description="$config['description'] ?? null">
        <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="eye" />معاينة</a>
        @if ($key !== 'hero' && $key !== 'about')
            <a href="{{ route('admin.sections.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل الأقسام</a>
        @endif
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <x-admin.card title="النصوص">
                <div class="space-y-5">
                    @if ($has('eyebrow'))
                        <x-admin.bilingual :label="$label('eyebrow', 'العنوان الصغير (فوق العنوان)')" name="form.eyebrow" />
                    @endif
                    @if ($has('title'))
                        <x-admin.bilingual :label="$label('title', 'العنوان الرئيسي')" name="form.title" required />
                    @endif
                    @if ($has('highlight'))
                        <x-admin.bilingual :label="$label('highlight', 'الجزء المميز من العنوان')" name="form.highlight" hint="يجب أن يكون جزءاً من العنوان كما هو، ويظهر بلون مميز" />
                    @endif
                    @if ($has('subtitle'))
                        <x-admin.bilingual :label="$label('subtitle', 'النص الوصفي')" name="form.subtitle" textarea rows="3" />
                    @endif
                    @if ($has('body'))
                        <x-admin.bilingual :label="$label('body', 'النص')" name="form.body" textarea rows="7" />
                    @endif
                </div>
            </x-admin.card>

            @if ($has('primary') || $has('secondary') || $has('badge'))
                <x-admin.card title="الأزرار" description="اترك الرابط فارغاً لاستخدام الصفحة الافتراضية بلغة الزائر (موصى به).">
                    <div class="space-y-5">
                        @if ($has('primary'))
                            <x-admin.bilingual :label="$label('primary', 'نص الزر الأساسي')" name="form.primary_text" />
                            <x-admin.input label="رابط الزر الأساسي" name="form.primary_url" wire:model="form.primary_url" dir="ltr" placeholder="/contact أو https://…" />
                        @endif
                        @if ($has('secondary'))
                            <x-admin.bilingual label="نص الزر الثانوي" name="form.secondary_text" />
                            <x-admin.input label="رابط الزر الثانوي" name="form.secondary_url" wire:model="form.secondary_url" dir="ltr" placeholder="/contact أو mailto:…" />
                        @endif
                        @if ($has('badge'))
                            <x-admin.bilingual label="نص الشارة على الصورة" name="form.secondary_text" hint="مثال: +5 سنوات" />
                            <x-admin.bilingual label="وصف الشارة" name="form.subtitle" />
                        @endif
                    </div>
                </x-admin.card>
            @endif

            @if (! empty($config['items']))
                <x-admin.card :title="$config['items']" description="اسحب لإعادة الترتيب.">
                    <x-slot:actions>
                        <button type="button" class="a-btn a-btn-secondary min-h-9" wire:click="addItem"><x-icon name="plus" />إضافة</button>
                    </x-slot:actions>
                    @if (empty($items))
                        <p class="text-sm text-slate-500">لا توجد عناصر.</p>
                    @endif
                    <ul class="space-y-3" wire:sort="sortItem">
                        @foreach ($items as $index => $item)
                            <li wire:key="item-{{ $item['uid'] }}" wire:sort:item="{{ $item['uid'] }}"
                                class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50/60 p-3 sm:grid-cols-[auto_9rem_1fr_1fr_auto] sm:items-start dark:border-white/10 dark:bg-white/5">
                                <button type="button" x-sort:handle class="a-icon-btn hidden cursor-grab sm:grid" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                                <label class="sr-only" for="item-icon-{{ $index }}">الأيقونة</label>
                                <select id="item-icon-{{ $index }}" wire:model.live="items.{{ $index }}.icon" class="a-input">
                                    @foreach (\App\Support\Icons::CHOICES as $icon)
                                        <option value="{{ $icon }}">{{ $icon }}</option>
                                    @endforeach
                                </select>
                                <x-admin.input name="items.{{ $index }}.title_ar" wire:model="items.{{ $index }}.title_ar" placeholder="النص بالعربية" aria-label="النص بالعربية" />
                                <x-admin.input name="items.{{ $index }}.title_en" wire:model="items.{{ $index }}.title_en" dir="ltr" placeholder="English text" aria-label="English text" />
                                <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="removeItem({{ $index }})" aria-label="حذف العنصر"><x-icon name="trash" /></button>
                            </li>
                        @endforeach
                    </ul>
                </x-admin.card>
            @endif
        </div>

        <div class="space-y-6">
            @if ($has('visible'))
                <x-admin.card>
                    <x-admin.toggle label="إظهار القسم في الموقع" wire:model="form.is_visible" />
                </x-admin.card>
            @endif
            @foreach ($config['images'] ?? [] as $field => [$imageLabel, $imageHint])
                <x-admin.card>
                    <x-admin.media-field :label="$imageLabel" :name="'form.'.$field" :value="$form[$field] ?? null" :hint="$imageHint" />
                </x-admin.card>
            @endforeach
        </div>
    </div>

    <x-admin.save-bar />
</form>
