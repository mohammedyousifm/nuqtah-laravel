<div>
    <x-admin.page-header title="التواصل الاجتماعي" description="تظهر في تذييل الموقع وقسم التواصل. رقم الواتساب والهاتف والبريد من إعدادات الموقع.">
        <button type="button" class="a-btn a-btn-primary" wire:click="create"><x-icon name="plus" />إضافة حساب</button>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <ul class="divide-y divide-slate-100 dark:divide-white/10" wire:sort="reorder">
            @forelse ($links as $link)
                <li wire:key="social-{{ $link->id }}" wire:sort:item="{{ $link->id }}" class="flex items-center gap-3 px-4 py-3">
                    <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                    <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-slate-100 text-ink dark:bg-white/10 dark:text-white"><x-icon :name="$link->icon()" class="size-5" /></span>
                    <div class="min-w-0 grow">
                        <p class="font-semibold text-ink dark:text-white">{{ $link->name() }} <span class="text-sm font-normal text-slate-500" dir="ltr">{{ $link->label }}</span></p>
                        <a href="{{ $link->url }}" target="_blank" rel="noopener" class="block truncate text-xs text-brand-700 dark:text-brand-300" dir="ltr">{{ $link->url }}</a>
                    </div>
                    <button type="button" wire:click="toggle({{ $link->id }}, 'is_active')"><x-admin.status :on="$link->is_active" on-label="ظاهر" /></button>
                    <button type="button" class="a-icon-btn" wire:click="edit({{ $link->id }})" aria-label="تعديل"><x-icon name="edit" /></button>
                    <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $link->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                </li>
            @empty
                <li><x-admin.empty icon="share" title="لا توجد حسابات" /></li>
            @endforelse
        </ul>
    </x-admin.card>

    <x-admin.modal wire:model="showForm" :title="$editingId ? 'تعديل الحساب' : 'إضافة حساب'" size="max-w-lg">
        <form wire:submit="save" id="social-form" class="space-y-4">
            <x-admin.select label="المنصة" name="form.platform" wire:model="form.platform" required>
                @foreach (\App\Models\SocialLink::PLATFORMS as $key => [$name])
                    <option value="{{ $key }}">{{ $name }}</option>
                @endforeach
            </x-admin.select>
            <x-admin.input type="url" label="الرابط" name="form.url" wire:model="form.url" dir="ltr" required placeholder="https://instagram.com/…" />
            <x-admin.input label="النص الظاهر" name="form.label" wire:model="form.label" dir="ltr" placeholder="@nuqtahweb" hint="يظهر أسفل اسم المنصة في قسم التواصل" />
            <x-admin.toggle label="ظاهر في الموقع" wire:model="form.is_active" />
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="social-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
