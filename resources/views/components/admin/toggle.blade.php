{{-- Accessible on/off switch: <x-admin.toggle label="منشور" wire:model="form.is_published" /> --}}
@props(['label', 'hint' => null])

<label class="flex cursor-pointer items-start justify-between gap-4 rounded-xl border border-slate-200 px-4 py-3 dark:border-white/10">
    <span>
        <span class="block text-sm font-semibold text-ink dark:text-slate-200">{{ $label }}</span>
        @if ($hint)<span class="mt-0.5 block text-xs text-slate-500">{{ $hint }}</span>@endif
    </span>
    <span class="relative mt-0.5 inline-flex shrink-0">
        <input type="checkbox" role="switch" class="peer sr-only" {{ $attributes }}>
        <span class="h-6 w-11 rounded-full bg-slate-300 transition-colors peer-checked:bg-brand-600 peer-focus-visible:ring-4 peer-focus-visible:ring-brand-500/30 dark:bg-white/20"></span>
        <span class="absolute start-0.5 top-0.5 size-5 rounded-full bg-white shadow transition-transform peer-checked:-translate-x-5"></span>
    </span>
</label>
