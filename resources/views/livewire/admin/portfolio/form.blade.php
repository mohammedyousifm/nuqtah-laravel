<form wire:submit="save">
    <x-admin.page-header :title="$project ? $project->name_ar : 'مشروع جديد'" description="بيانات المشروع وصفحته في معرض الأعمال.">
        @if ($project)
            <a href="{{ lroute('portfolio.show', $project, 'ar') }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="eye" />عرض في الموقع</a>
        @endif
        <a href="{{ route('admin.portfolio.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل المشاريع</a>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <x-admin.card title="المحتوى">
                <div class="space-y-5">
                    <x-admin.bilingual label="اسم المشروع" name="form.name" required live />
                    <x-admin.bilingual label="وصف مختصر (يظهر في البطاقة)" name="form.short" textarea rows="2" />
                    <x-admin.bilingual label="الوصف الكامل (صفحة المشروع)" name="form.description" textarea rows="10" hint="يدعم Markdown: ## عنوان، - قائمة، **نص عريض**" />
                </div>
            </x-admin.card>

            <x-admin.card title="معرض الصور" description="صور إضافية تظهر في صفحة المشروع. اسحب لإعادة الترتيب.">
                <x-slot:actions>
                    <button type="button" class="a-btn a-btn-secondary min-h-9" @click="$dispatch('open-media-picker', { field: 'gallery', multiple: true })"><x-icon name="plus" />إضافة صور</button>
                </x-slot:actions>
                @if ($galleryMedia->isEmpty())
                    <p class="text-sm text-slate-500">لا توجد صور إضافية.</p>
                @else
                    <ul class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4" wire:sort="sortGallery">
                        @foreach ($galleryMedia as $media)
                            <li wire:key="g-{{ $media->id }}" wire:sort:item="{{ $media->id }}" class="group relative overflow-hidden rounded-xl border border-slate-200 bg-slate-100 dark:border-white/10 dark:bg-white/5">
                                <img src="{{ $media->urlFor(480) }}" alt="" class="aspect-[4/3] w-full cursor-grab object-cover" x-sort:handle>
                                <button type="button" wire:click="removeFromGallery({{ $media->id }})" class="absolute end-2 top-2 grid size-8 place-items-center rounded-full bg-white/90 text-red-600 shadow" aria-label="إزالة من المعرض"><x-icon name="close" class="size-4" /></button>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.card>

            <x-admin.seo-fields :seo="$seo" :fallback-title="$form['name_ar']" :fallback-description="$form['short_ar']" :path="'/portfolio/'.$form['slug']" />
        </div>

        <div class="space-y-6">
            <x-admin.card title="النشر">
                <div class="space-y-3">
                    <x-admin.toggle label="منشور" wire:model="form.is_published" />
                    <x-admin.toggle label="مشروع مميز" wire:model="form.is_featured" />
                    <x-admin.input type="datetime-local" label="تاريخ النشر" name="form.published_at" wire:model="form.published_at" dir="ltr" hint="تاريخ مستقبلي = نشر مجدول" />
                </div>
            </x-admin.card>
            <x-admin.card title="التفاصيل">
                <div class="space-y-4">
                    <x-admin.select label="التصنيف" name="form.portfolio_category_id" wire:model="form.portfolio_category_id">
                        <option value="">بدون تصنيف</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                        @endforeach
                    </x-admin.select>
                    <x-admin.select label="الخدمة المرتبطة" name="form.service_id" wire:model="form.service_id" hint="يظهر المشروع في صفحة هذه الخدمة (ربط داخلي يفيد السيو)">
                        <option value="">بدون</option>
                        @foreach ($services as $svc)
                            <option value="{{ $svc->id }}">{{ $svc->title_ar }}</option>
                        @endforeach
                    </x-admin.select>
                    <x-admin.input label="الرابط المختصر (slug)" name="form.slug" wire:model="form.slug" dir="ltr" required hint="يظهر في /portfolio/…" />
                    <x-admin.input label="اسم العميل" name="form.client_name" wire:model="form.client_name" />
                    <x-admin.input type="url" label="رابط المشروع المباشر" name="form.project_url" wire:model="form.project_url" dir="ltr" placeholder="https://…" />
                    <x-admin.input label="التقنيات المستخدمة" name="form.technologies" wire:model="form.technologies" dir="ltr" hint="افصل بينها بفاصلة: Laravel, Tailwind CSS" />
                </div>
            </x-admin.card>
            <x-admin.card>
                <x-admin.media-field label="الصورة الرئيسية" name="form.image_id" :value="$form['image_id']" hint="المقاس المثالي 1600×1080. الصور بنسبة مختلفة تملأ البطاقة مع قص بسيط من الأطراف (يبقى أعلى الصورة ظاهراً دائماً)." />
            </x-admin.card>
        </div>
    </div>

    <x-admin.save-bar :cancel="route('admin.portfolio.index')" />
</form>
