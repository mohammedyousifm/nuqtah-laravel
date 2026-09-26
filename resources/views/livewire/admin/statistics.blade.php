<div>
    <x-admin.page-header title="الإحصائيات" description="الأرقام المعروضة في بطاقة الإحصائيات أسفل الواجهة الرئيسية وفي صفحة من نحن (يُنصح بـ 4 أرقام).">
        <button type="button" class="a-btn a-btn-primary" wire:click="create"><x-icon name="plus" />إضافة رقم</button>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <ul class="divide-y divide-slate-100 dark:divide-white/10" wire:sort="reorder">
            @forelse ($statistics as $stat)
                <li wire:key="stat-{{ $stat->id }}" wire:sort:item="{{ $stat->id }}" class="flex items-center gap-3 px-4 py-3">
                    <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                    <span class="w-24 shrink-0 text-2xl font-bold text-ink dark:text-white" dir="ltr">{{ $stat->display() }}</span>
                    <div class="min-w-0 grow">
                        <p class="font-semibold text-ink dark:text-white">{{ $stat->label_ar }}</p>
                        <p class="text-xs text-slate-500">{{ $stat->label_en }}</p>
                    </div>
                    <button type="button" wire:click="toggle({{ $stat->id }})"><x-admin.status :on="$stat->is_published" on-label="ظاهر" /></button>
                    <button type="button" class="a-icon-btn" wire:click="edit({{ $stat->id }})" aria-label="تعديل"><x-icon name="edit" /></button>
                    <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $stat->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                </li>
            @empty
                <li><x-admin.empty icon="chart" title="لا توجد إحصائيات" /></li>
            @endforelse
        </ul>
    </x-admin.card>

    <x-admin.modal wire:model="showForm" :title="$editingId ? 'تعديل الرقم' : 'رقم جديد'">
        <form wire:submit="save" id="stat-form" class="space-y-5">
            <div class="grid grid-cols-3 gap-3">
                <x-admin.input label="البادئة" name="form.prefix" wire:model="form.prefix" dir="ltr" placeholder="$" />
                <x-admin.input type="number" label="الرقم" name="form.value" wire:model="form.value" dir="ltr" min="0" required />
                <x-admin.input label="اللاحقة" name="form.suffix" wire:model="form.suffix" dir="ltr" placeholder="+ أو %" />
            </div>
            <x-admin.bilingual label="الوصف" name="form.label" required />
            <x-admin.toggle label="ظاهر في الموقع" wire:model="form.is_published" />
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="stat-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
