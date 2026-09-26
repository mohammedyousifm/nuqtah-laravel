<div>
    <x-admin.page-header title="الأعمال" description="مشاريع معرض الأعمال. تظهر أول 8 مشاريع في الصفحة الرئيسية حسب الترتيب.">
        <a href="{{ route('admin.portfolio.categories') }}" class="a-btn a-btn-secondary" wire:navigate><x-icon name="layers" />التصنيفات</a>
        <a href="{{ route('admin.portfolio.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />مشروع جديد</a>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <x-admin.list-toolbar placeholder="ابحث باسم المشروع أو العميل…">
            <label class="sm:w-48">
                <span class="sr-only">التصنيف</span>
                <select wire:model.live="category" class="a-input">
                    <option value="">كل التصنيفات</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                    @endforeach
                </select>
            </label>
        </x-admin.list-toolbar>

        @if ($projects->isEmpty())
            <x-admin.empty icon="monitor" title="لا توجد مشاريع" />
        @else
            <div class="relative overflow-x-auto">
                <table class="a-table">
                    <thead>
                        <tr>
                            <th class="w-10"><span class="sr-only">ترتيب</span></th>
                            <th>المشروع</th>
                            <th class="hidden md:table-cell">التصنيف</th>
                            <th>الحالة</th>
                            <th class="w-32"><span class="sr-only">إجراءات</span></th>
                        </tr>
                    </thead>
                    <tbody @if ($this->canSort()) wire:sort="reorder" @endif>
                        @foreach ($projects as $project)
                            <tr wire:key="project-{{ $project->id }}" @if ($this->canSort()) wire:sort:item="{{ $project->id }}" @endif>
                                <td>
                                    @if ($this->canSort())
                                        <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="h-11 w-16 shrink-0 overflow-hidden rounded-lg bg-slate-100 dark:bg-white/5">
                                            @if ($project->image)<img src="{{ $project->image->urlFor(480) }}" alt="" loading="lazy" class="size-full object-cover">@endif
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.portfolio.edit', $project->id) }}" wire:navigate class="font-semibold text-ink hover:text-brand-700 dark:text-white">{{ $project->name_ar }}</a>
                                            <p class="truncate text-xs text-slate-500">{{ $project->client_name ?: $project->name_en }}</p>
                                        </div>
                                        @if ($project->is_featured)<span class="a-badge a-badge-amber">مميز</span>@endif
                                    </div>
                                </td>
                                <td class="hidden md:table-cell">{{ $project->category?->name_ar ?? '—' }}</td>
                                <td>
                                    <button type="button" wire:click="togglePublished({{ $project->id }})" title="تبديل حالة النشر">
                                        <x-admin.status :on="$project->is_published" />
                                    </button>
                                    @if ($project->is_published && $project->published_at?->isFuture())
                                        <span class="a-badge a-badge-blue mt-1">مجدول {{ $project->published_at->format('Y-m-d') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <a href="{{ lroute('portfolio.show', $project, 'ar') }}" target="_blank" rel="noopener" class="a-icon-btn" aria-label="عرض في الموقع"><x-icon name="eye" /></a>
                                        <a href="{{ route('admin.portfolio.edit', $project->id) }}" wire:navigate class="a-icon-btn" aria-label="تعديل"><x-icon name="edit" /></a>
                                        <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $project->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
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
