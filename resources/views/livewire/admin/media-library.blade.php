<div>
    <x-admin.page-header title="مكتبة الوسائط" description="ارفع الصور مرة واحدة واستخدمها في أي قسم. تُحوَّل تلقائياً إلى WebP بأحجام متعددة لتسريع الموقع." />

    <label class="mb-6 flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-slate-300 bg-white px-6 py-8 text-center transition-colors hover:border-brand-400 dark:border-white/15 dark:bg-navy-900"
           x-data="{ over: false }" @dragover.prevent="over = true" @dragleave="over = false" @drop="over = false" :class="over && '!border-brand-500 bg-brand-50'">
        <span class="grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/15"><x-icon name="upload" /></span>
        <span class="font-semibold text-ink dark:text-white" wire:loading.remove wire:target="uploads">اسحب الصور هنا أو اضغط للاختيار</span>
        <span class="font-semibold text-brand-600" wire:loading wire:target="uploads">جارٍ الرفع والتحسين…</span>
        <span class="text-xs">JPG, PNG, WebP, AVIF, GIF, SVG — حتى 10MB للصورة و20 صورة في المرة</span>
        <input type="file" wire:model="uploads" multiple accept="image/*" class="sr-only">
    </label>
    @error('uploads') <p class="a-error -mt-4 mb-4">{{ $message }}</p> @enderror
    @error('uploads.*') <p class="a-error -mt-4 mb-4">{{ $message }}</p> @enderror

    <x-admin.card :padded="false">
        <x-slot:actions>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" wire:model.live="missingAlt" class="size-4 rounded border-slate-300 text-brand-600">
                بدون نص بديل فقط
            </label>
            <label class="relative">
                <span class="sr-only">بحث</span>
                <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="بحث…" class="a-input min-h-10 w-56 ps-9">
            </label>
        </x-slot:actions>

        @if ($items->isEmpty())
            <x-admin.empty icon="image" title="لا توجد صور" :text="$search ? 'جرّب كلمة بحث أخرى.' : 'ابدأ برفع أول صورة.'" />
        @else
            <ul class="grid grid-cols-2 gap-4 p-5 xs:grid-cols-3 md:grid-cols-4 xl:grid-cols-6">
                @foreach ($items as $media)
                    <li wire:key="media-{{ $media->id }}">
                        <button type="button" wire:click="edit({{ $media->id }})" class="group block w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-50 text-start transition hover:border-brand-400 hover:shadow-md dark:border-white/10 dark:bg-white/5">
                            <img src="{{ $media->urlFor(480) }}" alt="{{ $media->alt() }}" loading="lazy" class="aspect-square w-full object-cover">
                            <span class="block border-t border-slate-200 px-2.5 py-2 dark:border-white/10">
                                <span class="block truncate text-xs font-semibold text-ink dark:text-white">{{ $media->title ?: $media->original_name }}</span>
                                <span class="block text-[0.7rem] text-slate-500" dir="ltr">{{ $media->width }}×{{ $media->height }} · {{ $media->humanSize() }}</span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ul>
            <div class="border-t border-slate-100 px-5 py-3 dark:border-white/10">{{ $items->links() }}</div>
        @endif
    </x-admin.card>

    <x-admin.modal wire:model="showEdit" title="تفاصيل الصورة" size="max-w-3xl">
        @if ($editing)
            <form wire:submit="save" id="media-form" class="grid gap-6 md:grid-cols-[1fr_1.1fr]">
                <div>
                    <img src="{{ $editing->urlFor(960) }}" alt="" class="w-full rounded-xl border border-slate-200 bg-slate-100 object-contain dark:border-white/10">
                    <dl class="mt-3 grid grid-cols-2 gap-2 text-xs">
                        <dt class="text-slate-500">الأبعاد</dt><dd dir="ltr" class="text-end">{{ $editing->width }}×{{ $editing->height }}</dd>
                        <dt class="text-slate-500">الحجم</dt><dd dir="ltr" class="text-end">{{ $editing->humanSize() }}</dd>
                        <dt class="text-slate-500">النوع</dt><dd dir="ltr" class="text-end">{{ $editing->mime_type }}</dd>
                        <dt class="text-slate-500">الأحجام المتاحة</dt><dd dir="ltr" class="text-end">{{ implode(', ', array_keys($editing->variants ?? [])) ?: '—' }}</dd>
                    </dl>
                    <div class="mt-3 flex gap-2" x-data="{ copied: false }">
                        <input type="text" readonly value="{{ $editing->url() }}" class="a-input min-h-9 text-xs" dir="ltr" x-ref="url">
                        <button type="button" class="a-btn a-btn-secondary min-h-9 px-3" @click="navigator.clipboard.writeText($refs.url.value); copied = true; setTimeout(() => copied = false, 1500)">
                            <x-icon name="copy" /><span x-text="copied ? 'تم' : 'نسخ'"></span>
                        </button>
                    </div>
                </div>
                <div class="space-y-4">
                    <x-admin.input label="العنوان (للاستخدام الداخلي)" name="form.title" wire:model="form.title" />
                    <x-admin.input label="النص البديل" lang="عربي" name="form.alt_ar" wire:model="form.alt_ar" hint="وصف مختصر للصورة لقارئات الشاشة ومحركات البحث" />
                    <x-admin.input label="النص البديل" lang="English" name="form.alt_en" wire:model="form.alt_en" dir="ltr" />
                </div>
            </form>
        @endif
        <x-slot:footer>
            @if ($editing)
                <button type="button" class="a-btn a-btn-ghost me-auto text-red-600" wire:click="delete({{ $editing->id }})" wire:confirm="{{ __('admin.confirm_delete') }}">
                    <x-icon name="trash" />حذف الصورة
                </button>
            @endif
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إغلاق</button>
            <button type="submit" form="media-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
