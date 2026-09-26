<div>
    <x-admin.page-header title="كيف نعمل" description="خطوات العمل بالترتيب. الأرقام (01، 02…) تُحسب تلقائياً، ويمكن إضافة أي عدد من الخطوات.">
        <a href="{{ route('admin.sections.edit', 'process_intro') }}" class="a-btn a-btn-secondary" wire:navigate><x-icon name="edit" />عنوان القسم</a>
        <button type="button" class="a-btn a-btn-primary" wire:click="create"><x-icon name="plus" />خطوة جديدة</button>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <ol class="divide-y divide-slate-100 dark:divide-white/10" wire:sort="reorder">
            @forelse ($steps as $step)
                <li wire:key="step-{{ $step->id }}" wire:sort:item="{{ $step->id }}" class="flex items-center gap-3 px-4 py-3">
                    <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                    <span class="text-sm font-bold text-brand-600" dir="ltr">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-navy-900 text-brand-300"><x-icon :name="$step->icon" class="size-5" /></span>
                    <div class="min-w-0 grow">
                        <p class="font-semibold text-ink dark:text-white">{{ $step->title_ar }}</p>
                        <p class="line-clamp-1 text-sm">{{ $step->description_ar }}</p>
                    </div>
                    <button type="button" wire:click="toggle({{ $step->id }})"><x-admin.status :on="$step->is_published" on-label="ظاهر" /></button>
                    <button type="button" class="a-icon-btn" wire:click="edit({{ $step->id }})" aria-label="تعديل"><x-icon name="edit" /></button>
                    <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $step->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                </li>
            @empty
                <li><x-admin.empty icon="list" title="لا توجد خطوات" /></li>
            @endforelse
        </ol>
    </x-admin.card>

    <x-admin.modal wire:model="showForm" :title="$editingId ? 'تعديل الخطوة' : 'خطوة جديدة'" size="max-w-3xl">
        <form wire:submit="save" id="step-form" class="space-y-5">
            <x-admin.bilingual label="عنوان الخطوة" name="form.title" required />
            <x-admin.bilingual label="الوصف" name="form.description" textarea rows="2" />
            <x-admin.icon-picker name="form.icon" :value="$form['icon'] ?? null" />
            <x-admin.media-field label="صورة (اختيارية)" name="form.image_id" :value="$form['image_id'] ?? null" />
            <x-admin.toggle label="ظاهرة في الموقع" wire:model="form.is_published" />
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="step-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
