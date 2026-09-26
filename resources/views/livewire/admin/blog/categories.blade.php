<div>
    <x-admin.page-header title="تصنيفات المدونة" description="تظهر كروابط تصفية في صفحة المدونة، ولكل تصنيف صفحة على /blog/category/…">
        <a href="{{ route('admin.blog.index') }}" class="a-btn a-btn-ghost" wire:navigate>كل المقالات</a>
        <button type="button" class="a-btn a-btn-primary" wire:click="create"><x-icon name="plus" />تصنيف جديد</button>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <ul class="divide-y divide-slate-100 dark:divide-white/10" wire:sort="reorder">
            @forelse ($categories as $category)
                <li wire:key="bcat-{{ $category->id }}" wire:sort:item="{{ $category->id }}" class="flex items-center gap-3 px-4 py-3">
                    <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                    <div class="min-w-0 grow">
                        <p class="font-semibold text-ink dark:text-white">{{ $category->name_ar }} <span class="text-sm font-normal text-slate-500">· {{ $category->name_en }}</span></p>
                        <p class="text-xs text-slate-500" dir="ltr">/blog/category/{{ $category->slug }}</p>
                    </div>
                    <span class="a-badge a-badge-gray">{{ $category->posts_count }} مقال</span>
                    <button type="button" class="a-icon-btn" wire:click="edit({{ $category->id }})" aria-label="تعديل"><x-icon name="edit" /></button>
                    <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $category->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                </li>
            @empty
                <li><x-admin.empty icon="layers" title="لا توجد تصنيفات" /></li>
            @endforelse
        </ul>
    </x-admin.card>

    <x-admin.modal wire:model="showForm" :title="$editingId ? 'تعديل التصنيف' : 'تصنيف جديد'" size="max-w-lg">
        <form wire:submit="save" id="bcat-form" class="space-y-4">
            <x-admin.input label="الاسم" lang="عربي" name="form.name_ar" wire:model="form.name_ar" required />
            <x-admin.input label="الاسم" lang="English" name="form.name_en" wire:model="form.name_en" dir="ltr" />
            <x-admin.input label="الرابط المختصر" name="form.slug" wire:model="form.slug" dir="ltr" hint="يُنشأ تلقائياً من الاسم الإنجليزي إن تُرك فارغاً" />
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="bcat-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
