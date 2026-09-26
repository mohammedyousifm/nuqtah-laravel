<div>
    <x-admin.page-header title="الصفحات" description="صفحات نصية مثل سياسة الخصوصية والشروط والأحكام. تُعرض على الرابط /slug.">
        <a href="{{ route('admin.pages.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />صفحة جديدة</a>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <x-admin.list-toolbar placeholder="ابحث في الصفحات…" />
        @if ($pages->isEmpty())
            <x-admin.empty icon="file" title="لا توجد صفحات" />
        @else
            <div class="relative overflow-x-auto">
                <table class="a-table">
                    <thead><tr><th>الصفحة</th><th class="hidden md:table-cell">الرابط</th><th>الحالة</th><th class="w-32"><span class="sr-only">إجراءات</span></th></tr></thead>
                    <tbody>
                        @foreach ($pages as $page)
                            <tr wire:key="page-{{ $page->id }}">
                                <td>
                                    <a href="{{ route('admin.pages.edit', $page->id) }}" wire:navigate class="font-semibold text-ink hover:text-brand-700 dark:text-white">{{ $page->title_ar }}</a>
                                    @if ($page->show_in_footer)<span class="a-badge a-badge-blue ms-2">في التذييل</span>@endif
                                </td>
                                <td class="hidden md:table-cell"><span class="text-xs text-slate-500" dir="ltr">/{{ $page->slug }}</span></td>
                                <td><button type="button" wire:click="togglePublished({{ $page->id }})"><x-admin.status :on="$page->is_published" /></button></td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ lroute('page', $page, 'ar') }}" target="_blank" rel="noopener" class="a-icon-btn" aria-label="عرض"><x-icon name="eye" /></a>
                                        <a href="{{ route('admin.pages.edit', $page->id) }}" wire:navigate class="a-icon-btn" aria-label="تعديل"><x-icon name="edit" /></a>
                                        <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $page->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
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
