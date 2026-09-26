<div>
    <x-admin.page-header title="المدونة" description="مقالات المدونة على /blog. تظهر أحدث 3 مقالات منشورة في الصفحة الرئيسية.">
        <a href="{{ route('admin.blog.categories') }}" class="a-btn a-btn-secondary" wire:navigate><x-icon name="layers" />التصنيفات</a>
        <a href="{{ route('admin.blog.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />مقال جديد</a>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center dark:border-white/10">
            <label class="relative grow">
                <span class="sr-only">بحث</span>
                <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="ابحث في المقالات…" class="a-input ps-9">
            </label>
            <label class="sm:w-40">
                <span class="sr-only">الحالة</span>
                <select wire:model.live="status" class="a-input">
                    <option value="">كل الحالات</option>
                    <option value="published">منشور</option>
                    <option value="scheduled">مجدول</option>
                    <option value="draft">مسودة</option>
                </select>
            </label>
            <label class="sm:w-44">
                <span class="sr-only">التصنيف</span>
                <select wire:model.live="category" class="a-input">
                    <option value="">كل التصنيفات</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name_ar }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        @if ($posts->isEmpty())
            <x-admin.empty icon="file" title="لا توجد مقالات">
                <a href="{{ route('admin.blog.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />اكتب أول مقال</a>
            </x-admin.empty>
        @else
            <div class="relative overflow-x-auto">
                <table class="a-table">
                    <thead><tr><th>المقال</th><th class="hidden md:table-cell">التصنيف</th><th>الحالة</th><th class="hidden lg:table-cell">تاريخ النشر</th><th class="w-32"><span class="sr-only">إجراءات</span></th></tr></thead>
                    <tbody>
                        @foreach ($posts as $post)
                            @php $scheduled = $post->is_published && $post->published_at?->isFuture(); @endphp
                            <tr wire:key="post-{{ $post->id }}">
                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="h-11 w-16 shrink-0 overflow-hidden rounded-lg bg-slate-100 dark:bg-white/5">
                                            @if ($post->image)<img src="{{ $post->image->urlFor(480) }}" alt="" loading="lazy" class="size-full object-cover">@endif
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.blog.edit', $post->id) }}" wire:navigate class="line-clamp-1 font-semibold text-ink hover:text-brand-700 dark:text-white">{{ $post->title_ar }}</a>
                                            <p class="truncate text-xs text-slate-500">{{ $post->author?->name ?? '—' }} · {{ $post->readingMinutes('ar') }} د</p>
                                        </div>
                                        @if ($post->is_featured)<span class="a-badge a-badge-amber">مميز</span>@endif
                                    </div>
                                </td>
                                <td class="hidden md:table-cell">{{ $post->category?->name_ar ?? '—' }}</td>
                                <td>
                                    <button type="button" wire:click="togglePublished({{ $post->id }})" title="تبديل حالة النشر">
                                        @if ($scheduled)
                                            <span class="a-badge a-badge-blue">مجدول</span>
                                        @else
                                            <x-admin.status :on="$post->is_published" off-label="مسودة" />
                                        @endif
                                    </button>
                                </td>
                                <td class="hidden text-xs whitespace-nowrap text-slate-500 lg:table-cell">{{ $post->published_at?->timezone(settings()->get('timezone', 'Asia/Riyadh'))->format('Y-m-d H:i') ?? '—' }}</td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        @if ($post->is_published && ! $scheduled)
                                            <a href="{{ lroute('blog.show', $post, 'ar') }}" target="_blank" rel="noopener" class="a-icon-btn" aria-label="عرض في الموقع"><x-icon name="eye" /></a>
                                        @endif
                                        <a href="{{ route('admin.blog.edit', $post->id) }}" wire:navigate class="a-icon-btn" aria-label="تعديل"><x-icon name="edit" /></a>
                                        <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $post->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-3 dark:border-white/10">{{ $posts->links() }}</div>
        @endif
    </x-admin.card>
</div>
