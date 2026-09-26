{{--
    Modal bound to a Livewire boolean:
    <x-admin.modal wire:model="showForm" title="..."> … <x-slot:footer>…</x-slot:footer></x-admin.modal>
--}}
@props(['title' => null, 'size' => 'max-w-2xl'])

<div x-data="{ open: @entangle($attributes->wire('model')) }" x-cloak x-show="open"
     @keydown.escape.window="open = false" class="fixed inset-0 z-[60] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true">
    <div x-show="open" x-transition.opacity class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm" @click="open = false"></div>
    <div x-show="open" x-transition x-trap.inert="open"
         class="relative flex max-h-[92dvh] w-full {{ $size }} flex-col rounded-t-2xl bg-white shadow-2xl sm:rounded-2xl dark:bg-navy-900">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-white/10">
            <h3 class="text-base font-bold">{{ $title }}</h3>
            <button type="button" class="a-icon-btn" @click="open = false" aria-label="إغلاق"><x-icon name="close" /></button>
        </div>
        <div class="overflow-y-auto p-5">{{ $slot }}</div>
        @isset($footer)
            <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 px-5 py-4 dark:border-white/10">{{ $footer }}</div>
        @endisset
    </div>
</div>
