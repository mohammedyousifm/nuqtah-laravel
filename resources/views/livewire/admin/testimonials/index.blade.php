<div>
    <x-admin.page-header title="آراء العملاء" description="تظهر في شريط آراء العملاء، وتُستخدم أسماء الشركات (أو شعاراتها) في شريط «شركاء في نجاحنا».">
        <a href="{{ route('admin.testimonials.create') }}" class="a-btn a-btn-primary" wire:navigate><x-icon name="plus" />رأي جديد</a>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <x-admin.list-toolbar placeholder="ابحث بالاسم أو الشركة…" />

        @if ($testimonials->isEmpty())
            <x-admin.empty icon="star" title="لا توجد آراء" />
        @else
            <ul class="divide-y divide-slate-100 dark:divide-white/10" @if ($this->canSort()) wire:sort="reorder" @endif>
                @foreach ($testimonials as $t)
                    <li wire:key="t-{{ $t->id }}" @if ($this->canSort()) wire:sort:item="{{ $t->id }}" @endif class="flex flex-wrap items-start gap-3 px-4 py-4 sm:flex-nowrap">
                        @if ($this->canSort())
                            <button type="button" x-sort:handle class="a-icon-btn cursor-grab" aria-label="سحب لإعادة الترتيب"><x-icon name="grip" /></button>
                        @endif
                        @if ($t->avatar)
                            <img src="{{ $t->avatar->urlFor(480) }}" alt="" class="size-11 shrink-0 rounded-full object-cover">
                        @else
                            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-brand-600 font-bold text-white">{{ mb_substr($t->name_ar, 0, 1) }}</span>
                        @endif
                        <div class="min-w-0 grow">
                            <p class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.testimonials.edit', $t->id) }}" wire:navigate class="font-semibold text-ink hover:text-brand-700 dark:text-white">{{ $t->name_ar }}</a>
                                <span class="text-xs text-slate-500">{{ collect([$t->position_ar, $t->company_ar])->filter()->implode(' — ') }}</span>
                                <span class="text-sm text-star" aria-label="التقييم {{ $t->rating }} من 5">{{ str_repeat('★', $t->rating) }}</span>
                            </p>
                            <p class="mt-1 line-clamp-2 text-sm">{{ $t->body_ar }}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" wire:click="togglePublished({{ $t->id }})" title="تبديل حالة النشر"><x-admin.status :on="$t->is_published" /></button>
                            <a href="{{ route('admin.testimonials.edit', $t->id) }}" wire:navigate class="a-icon-btn" aria-label="تعديل"><x-icon name="edit" /></a>
                            <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $t->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-admin.card>
</div>
