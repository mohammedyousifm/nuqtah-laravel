{{-- Sticky save area at the bottom of long forms (place inside the <form>). --}}
@props(['label' => 'حفظ التغييرات', 'cancel' => null])

<div class="sticky bottom-0 z-20 -mx-4 mt-6 flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 bg-slate-100/90 px-4 py-3 backdrop-blur md:-mx-6 md:px-6 lg:-mx-8 lg:px-8 dark:border-white/10 dark:bg-navy-950/90">
    {{ $slot }}
    @if ($cancel)
        <a href="{{ $cancel }}" class="a-btn a-btn-secondary" wire:navigate>إلغاء</a>
    @endif
    <button type="submit" class="a-btn a-btn-primary min-w-32" wire:loading.attr="disabled" wire:target="save">
        <span wire:loading.remove wire:target="save">{{ $label }}</span>
        <span wire:loading wire:target="save">جارٍ الحفظ…</span>
    </button>
</div>
