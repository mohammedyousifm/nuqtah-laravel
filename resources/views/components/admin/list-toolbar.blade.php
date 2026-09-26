{{-- Search + status filter used above content tables. --}}
@props(['statusFilter' => true, 'placeholder' => 'بحث…'])

<div class="flex flex-col gap-3 border-b border-slate-100 p-4 sm:flex-row sm:items-center dark:border-white/10">
    <label class="relative grow">
        <span class="sr-only">بحث</span>
        <x-icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $placeholder }}" class="a-input ps-9">
    </label>
    @if ($statusFilter)
        <label class="sm:w-44">
            <span class="sr-only">الحالة</span>
            <select wire:model.live="status" class="a-input">
                <option value="">كل الحالات</option>
                <option value="published">منشور</option>
                <option value="hidden">مخفي</option>
            </select>
        </label>
    @endif
    {{ $slot }}
</div>
