<form wire:submit="save">
    <x-admin.page-header :title="$page ? $page->title_ar : 'صفحة جديدة'">
        @if ($page)
            <a href="{{ lroute('page', $page, 'ar') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="eye" />عرض في الموقع</a>
        @endif
        <a href="{{ route('admin.pages.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل الصفحات</a>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <x-admin.card title="المحتوى">
                <div class="space-y-5">
                    <x-admin.bilingual label="عنوان الصفحة" name="form.title" required />
                    <x-admin.bilingual label="محتوى الصفحة" name="form.body" textarea rows="16" hint="يدعم Markdown: ## عنوان، - قائمة، **نص عريض**، [رابط](https://…)" />
                </div>
            </x-admin.card>
            <x-admin.seo-fields :seo="$seo" :fallback-title="$form['title_ar']" :fallback-description="$form['body_ar']" :path="'/'.$form['slug']" />
        </div>
        <div class="space-y-6">
            <x-admin.card title="النشر">
                <div class="space-y-3">
                    <x-admin.toggle label="منشورة" wire:model="form.is_published" />
                    <x-admin.toggle label="إظهار الرابط في تذييل الموقع" wire:model="form.show_in_footer" />
                </div>
            </x-admin.card>
            <x-admin.card title="الرابط">
                <x-admin.input label="الرابط المختصر (slug)" name="form.slug" wire:model="form.slug" dir="ltr" required hint="مثال: privacy ← /privacy و /en/privacy" />
            </x-admin.card>
        </div>
    </div>

    <x-admin.save-bar :cancel="route('admin.pages.index')" />
</form>
