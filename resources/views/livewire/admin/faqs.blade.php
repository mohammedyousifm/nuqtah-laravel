<div>
    <x-admin.page-header title="الأسئلة الشائعة" description="تظهر في الصفحة الرئيسية و/أو صفحة الخدمة المرتبطة، وتُضاف تلقائياً كبيانات FAQPage لتظهر في نتائج جوجل.">
        <a href="{{ route('admin.sections.edit', 'faq_intro') }}" class="a-btn a-btn-secondary" wire:navigate><x-icon name="edit" />عنوان القسم</a>
        <button type="button" class="a-btn a-btn-primary" wire:click="create"><x-icon name="plus" />سؤال جديد</button>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <div class="border-b border-slate-100 p-4 dark:border-white/10">
            <label class="block sm:w-72">
                <span class="sr-only">عرض</span>
                <select wire:model.live="filter" class="a-input">
                    <option value="">كل الأسئلة</option>
                    <option value="home">الصفحة الرئيسية</option>
                    @foreach ($services as $svc)
                        <option value="{{ $svc->id }}">خدمة: {{ $svc->title_ar }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <ul class="divide-y divide-slate-100 dark:divide-white/10" @if ($filter === '') wire:sort="reorder" @endif>
            @forelse ($faqs as $faq)
                <li wire:key="faq-{{ $faq->id }}" @if ($filter === '') wire:sort:item="{{ $faq->id }}" @endif class="flex items-start gap-3 px-4 py-3">
                    @if ($filter === '')
                        <button type="button" x-sort:handle class="a-icon-btn mt-0.5 cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                    @endif
                    <div class="min-w-0 grow">
                        <p class="font-semibold text-ink dark:text-white">{{ $faq->question_ar }}</p>
                        <p class="mt-0.5 line-clamp-1 text-sm">{{ $faq->answer_ar }}</p>
                        <p class="mt-1.5 flex flex-wrap gap-1.5">
                            @if ($faq->show_on_home)<span class="a-badge a-badge-blue">الرئيسية</span>@endif
                            @if ($faq->service)<span class="a-badge a-badge-gray">{{ $faq->service->title_ar }}</span>@endif
                            @if (! $faq->question_en)<span class="a-badge a-badge-amber">بدون ترجمة</span>@endif
                        </p>
                    </div>
                    <button type="button" wire:click="toggle({{ $faq->id }})"><x-admin.status :on="$faq->is_published" on-label="ظاهر" /></button>
                    <button type="button" class="a-icon-btn" wire:click="edit({{ $faq->id }})" aria-label="تعديل"><x-icon name="edit" /></button>
                    <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $faq->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                </li>
            @empty
                <li><x-admin.empty icon="chat" title="لا توجد أسئلة" /></li>
            @endforelse
        </ul>
    </x-admin.card>

    <x-admin.modal wire:model="showForm" :title="$editingId ? 'تعديل السؤال' : 'سؤال جديد'" size="max-w-3xl">
        <form wire:submit="save" id="faq-form" class="space-y-5">
            <x-admin.bilingual label="السؤال" name="form.question" required />
            <x-admin.bilingual label="الإجابة" name="form.answer" textarea rows="4" required hint="يدعم Markdown البسيط" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.select label="الخدمة المرتبطة (اختياري)" name="form.service_id" wire:model="form.service_id" hint="يظهر السؤال في صفحة هذه الخدمة">
                    <option value="">بدون</option>
                    @foreach ($services as $svc)
                        <option value="{{ $svc->id }}">{{ $svc->title_ar }}</option>
                    @endforeach
                </x-admin.select>
                <div class="space-y-3">
                    <x-admin.toggle label="إظهار في الصفحة الرئيسية" wire:model="form.show_on_home" />
                    <x-admin.toggle label="منشور" wire:model="form.is_published" />
                </div>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="faq-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
