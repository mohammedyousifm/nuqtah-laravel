@php $live = $post && $post->is_published && $post->published_at && ! $post->published_at->isFuture(); @endphp

<form wire:submit="save">
    <x-admin.page-header :title="$post ? $post->title_ar : 'مقال جديد'" :description="$post ? 'تعديل المقال وإعدادات نشره.' : 'اكتب مقالاً جديداً للمدونة.'">
        @if ($live)
            <a href="{{ lroute('blog.show', $post, 'ar') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="eye" />عرض في الموقع</a>
        @endif
        <a href="{{ route('admin.blog.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل المقالات</a>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <x-admin.card title="المقال">
                <div class="space-y-5">
                    <x-admin.bilingual label="عنوان المقال" name="form.title" required live />
                    <x-admin.bilingual label="المقتطف (يظهر في البطاقة وأعلى المقال)" name="form.excerpt" textarea rows="2" hint="إن تُرك فارغاً يُستخدم بداية المقال" />
                </div>
            </x-admin.card>

            <x-admin.card title="نص المقال" description="يدعم Markdown: ## عنوان فرعي، - قائمة، 1. قائمة مرقمة، **عريض**، [رابط](https://…)، > اقتباس">
                <x-slot:actions>
                    <button type="button" class="a-btn min-h-9 {{ $previewLang === 'ar' ? 'a-btn-primary' : 'a-btn-secondary' }}" wire:click="preview('ar')"><x-icon name="eye" />معاينة العربي</button>
                    <button type="button" class="a-btn min-h-9 {{ $previewLang === 'en' ? 'a-btn-primary' : 'a-btn-secondary' }}" wire:click="preview('en')">Preview EN</button>
                </x-slot:actions>
                @if ($previewLang)
                    <div class="a-prose mb-5 rounded-xl border border-slate-200 bg-slate-50 p-5 dark:border-white/10 dark:bg-white/5" dir="{{ $previewLang === 'ar' ? 'rtl' : 'ltr' }}">
                        {!! rich_text($form['body_'.$previewLang] ?: $form['body_ar']) ?: '<p class="text-slate-500">لا يوجد نص بعد.</p>' !!}
                    </div>
                @endif
                <div class="space-y-5">
                    <x-admin.textarea label="النص" lang="عربي" name="form.body_ar" wire:model="form.body_ar" rows="18" required dir="rtl" />
                    <x-admin.textarea label="النص" lang="English" name="form.body_en" wire:model="form.body_en" rows="14" dir="ltr" hint="اتركه فارغاً لعرض النص العربي في النسخة الإنجليزية" />
                </div>
            </x-admin.card>

            <x-admin.seo-fields :seo="$seo" :fallback-title="$form['title_ar']" :fallback-description="$form['excerpt_ar'] ?: $form['body_ar']" :path="'/blog/'.$form['slug']" />
        </div>

        <div class="space-y-6">
            <x-admin.card title="النشر">
                <div class="space-y-3">
                    <x-admin.toggle label="منشور" hint="أوقفه لحفظ المقال كمسودة" wire:model="form.is_published" />
                    <x-admin.input type="datetime-local" label="تاريخ النشر" name="form.published_at" wire:model="form.published_at" dir="ltr"
                                   hint="تاريخ مستقبلي = نشر مجدول تلقائياً ({{ settings()->get('timezone', 'Asia/Riyadh') }})" />
                    <x-admin.toggle label="مقال مميز" wire:model="form.is_featured" />
                </div>
            </x-admin.card>
            <x-admin.card title="التصنيف والرابط">
                <div class="space-y-4">
                    <x-admin.select label="التصنيف" name="form.blog_category_id" wire:model="form.blog_category_id">
                        <option value="">بدون تصنيف</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                        @endforeach
                    </x-admin.select>
                    <a href="{{ route('admin.blog.categories') }}" class="text-xs font-semibold text-brand-700 dark:text-brand-300" wire:navigate>إدارة التصنيفات</a>
                    <x-admin.input label="الرابط المختصر (slug)" name="form.slug" wire:model="form.slug" dir="ltr" required hint="يظهر في /blog/… — أحرف إنجليزية صغيرة وشرطات" />
                </div>
            </x-admin.card>
            <x-admin.card>
                <x-admin.media-field label="صورة الغلاف" name="form.image_id" :value="$form['image_id']" hint="المقاس المثالي 1600×900 (16:9)." />
            </x-admin.card>
        </div>
    </div>

    <x-admin.save-bar :cancel="route('admin.blog.index')" />
</form>
