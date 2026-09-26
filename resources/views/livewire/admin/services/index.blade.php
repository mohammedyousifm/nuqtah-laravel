<div>
    <x-admin.page-header title="الخدمات" description="تظهر الخدمات في الصفحة الرئيسية وصفحة الخدمات، ولكل خدمة صفحة تفاصيل خاصة.">
        <a href="{{ route('admin.services.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />خدمة جديدة</a>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <x-admin.list-toolbar placeholder="ابحث في الخدمات…" />

        @if ($services->isEmpty())
            <x-admin.empty icon="briefcase" title="لا توجد خدمات" />
        @else
            <div class="relative overflow-x-auto">
                <table class="a-table">
                    <thead>
                        <tr>
                            <th class="w-10"><span class="sr-only">ترتيب</span></th>
                            <th>الخدمة</th>
                            <th class="hidden md:table-cell">الرابط</th>
                            <th>الحالة</th>
                            <th class="w-32"><span class="sr-only">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody @if ($this->canSort()) wire:sort="reorder" @endif>
                        @foreach ($services as $service)
                            <tr wire:key="service-{{ $service->id }}" @if ($this->canSort()) wire:sort:item="{{ $service->id }}" @endif>
                                <td>
                                    @if ($this->canSort())
                                        <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-300"><x-icon :name="$service->icon" class="size-5" /></span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.services.edit', $service->id) }}" wire:navigate class="font-semibold text-ink hover:text-brand-700 dark:text-white">{{ $service->title_ar }}</a>
                                            <p class="truncate text-xs text-slate-500">{{ $service->title_en }}</p>
                                        </div>
                                        @if ($service->is_featured)<span class="a-badge a-badge-amber">مميزة</span>@endif
                                    </div>
                                </td>
                                <td class="hidden md:table-cell"><span class="text-xs text-slate-500" dir="ltr">/services/{{ $service->slug }}</span></td>
                                <td>
                                    <button type="button" wire:click="togglePublished({{ $service->id }})" title="تبديل حالة النشر">
                                        <x-admin.status :on="$service->is_published" />
                                    </button>
                                </td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ lroute('services.show', $service, 'ar') }}" target="_blank" rel="noopener" class="a-icon-btn" aria-label="عرض في الموقع"><x-icon name="eye" /></a>
                                        <a href="{{ route('admin.services.edit', $service->id) }}" wire:navigate class="a-icon-btn" aria-label="تعديل"><x-icon name="edit" /></a>
                                        <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $service->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-admin.card>
</div>
