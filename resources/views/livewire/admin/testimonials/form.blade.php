<form wire:submit="save">
    <x-admin.page-header :title="$testimonial ? $testimonial->name_ar : 'رأي جديد'">
        <a href="{{ route('admin.testimonials.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل الآراء</a>
    </x-admin.page-header>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <div class="space-y-6">
            <x-admin.card title="العميل">
                <div class="space-y-5">
                    <x-admin.bilingual label="اسم العميل" name="form.name" required />
                    <x-admin.bilingual label="المسمى الوظيفي" name="form.position" />
                    <x-admin.bilingual label="الشركة" name="form.company" hint="يظهر اسم الشركة أيضاً في شريط «شركاء في نجاحنا»" />
                </div>
            </x-admin.card>
            <x-admin.card title="الرأي">
                <div class="space-y-5">
                    <x-admin.bilingual label="نص الرأي" name="form.body" textarea rows="4" required />
                    <div>
                        <p class="a-label">التقييم</p>
                        <div class="flex gap-1" role="radiogroup" aria-label="التقييم">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('form.rating', {{ $i }})" role="radio" aria-checked="{{ (int) $form['rating'] === $i ? 'true' : 'false' }}" aria-label="{{ $i }} من 5"
                                        @class(['text-3xl leading-none transition-colors', 'text-star' => $i <= (int) $form['rating'], 'text-slate-300 dark:text-white/20' => $i > (int) $form['rating']])>★</button>
                            @endfor
                        </div>
                        @error('form.rating')<p class="a-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </x-admin.card>
        </div>
        <div class="space-y-6">
            <x-admin.card title="النشر">
                <x-admin.toggle label="منشور" wire:model="form.is_published" />
            </x-admin.card>
            <x-admin.card>
                <x-admin.media-field label="صورة العميل (اختيارية)" name="form.avatar_id" :value="$form['avatar_id']" hint="بدونها يظهر الحرف الأول من الاسم." />
            </x-admin.card>
            <x-admin.card>
                <x-admin.media-field label="شعار الشركة (اختياري)" name="form.logo_id" :value="$form['logo_id']" hint="يُفضّل PNG أو SVG بخلفية شفافة." />
            </x-admin.card>
        </div>
    </div>

    <x-admin.save-bar :cancel="route('admin.testimonials.index')" />
</form>
