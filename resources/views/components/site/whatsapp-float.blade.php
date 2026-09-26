@if (settings()->whatsappNumber())
    <a href="{{ settings()->whatsappUrl() }}" target="_blank" rel="noopener"
       class="fixed end-4 bottom-[max(1rem,env(safe-area-inset-bottom))] z-30 grid size-14 place-items-center rounded-full bg-whatsapp text-white shadow-[0_12px_30px_-8px_rgb(31_168_85/0.7)] transition-[transform,opacity] duration-300 hover:scale-105 md:end-6 md:bottom-6"
       aria-label="{{ __('site.a11y.whatsapp') }}" data-wa-float>
        <x-icon name="whatsapp" class="size-7" />
    </a>
@endif
