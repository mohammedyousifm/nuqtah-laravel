<form wire:submit="save">
    <x-admin.page-header :title="$service ? $service->title_ar : 'خدمة جديدة'" :description="$service ? 'تعديل بيانات الخدمة وصفحتها.' : 'أضف خدمة جديدة لتظهر في الموقع.'">
        @if ($service)
            <a href="{{ lroute('services.show', $service, 'ar') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="eye" />عرض في الموقع</a>
        @endif
        <a href="{{ route('admin.services.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل الخدمات</a>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <x-admin.card title="المحتوى">
                <div class="space-y-5">
                    <x-admin.bilingual label="اسم الخدمة" name="form.title" required live />
                    <x-admin.bilingual label="وصف مختصر (يظهر في البطاقة)" name="form.short" textarea rows="2" />
                    <x-admin.bilingual label="الوصف الكامل (صفحة الخدمة)" name="form.description" textarea rows="12"
                                       hint="يدعم Markdown: ## عنوان، - قائمة، **نص عريض**" />
                </div>
            </x-admin.card>

            <x-admin.seo-fields :seo="$seo" :fallback-title="$form['title_ar']" :fallback-description="$form['short_ar']" :path="'/services/'.$form['slug']" />
        </div>

        <div class="space-y-6">
            <x-admin.card title="النشر">
                <div class="space-y-3">
                    <x-admin.toggle label="منشورة" hint="الخدمات المخفية لا تظهر في الموقع" wire:model="form.is_published" />
                    <x-admin.toggle label="خدمة مميزة" wire:model="form.is_featured" />
                </div>
            </x-admin.card>
            <x-admin.card title="الرابط">
                <x-admin.input name="form.slug" wire:model="form.slug" dir="ltr" required label="الرابط المختصر (slug)"
                               hint="أحرف إنجليزية صغيرة وأرقام وشرطات — يظهر في رابط الصفحة /services/…" />
            </x-admin.card>
            <x-admin.card>
                <x-admin.icon-picker name="form.icon" :value="$form['icon']" />
            </x-admin.card>
            <x-admin.card>
                <x-admin.media-field label="صورة الخدمة (اختيارية)" name="form.image_id" :value="$form['image_id']" hint="تظهر أعلى صفحة الخدمة. يُفضّل 16:9." />
            </x-admin.card>
        </div>
    </div>

    <x-admin.save-bar :cancel="route('admin.services.index')" />
</form>
