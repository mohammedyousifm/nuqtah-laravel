@php
    use App\Support\Localization;
    use App\Support\Navigation;

    $nav = Navigation::main();
    $other = Localization::other();
    $phone = settings()->get('phone');
    $siteName = settings()->tr('site_name');
@endphp

<header class="site-header fixed inset-x-0 top-0 z-40 pt-3 md:pt-4" data-header>
    <div class="container-x">
        <div class="nav-shell flex min-h-[4.25rem] items-center justify-between gap-3 rounded-2xl border border-white/60 bg-white/95 ps-4 pe-2.5 shadow-[0_12px_40px_-20px_rgb(5_11_26/0.5)] backdrop-blur-md md:ps-5 md:pe-3">
            <a href="{{ lroute('home') }}" class="flex shrink-0 items-center gap-2.5 rounded-lg" aria-label="{{ __('site.a11y.home', ['name' => $siteName]) }}">
                <x-site.logo />
            </a>

            <nav class="hidden xl:block" aria-label="{{ __('site.a11y.main_nav') }}">
                <ul class="flex items-center gap-0.5 2xl:gap-1.5">
                    @foreach ($nav as $item)
                        <li>
                            <a class="nav-link" href="{{ $item['url'] }}"
                               @if ($item['active']) aria-current="page" @endif
                               @if ($item['external']) target="_blank" rel="noopener" @endif>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="flex items-center gap-1.5 sm:gap-2">
                <a href="{{ Localization::switchUrl($other) }}" hreflang="{{ $other }}" lang="{{ $other }}"
                   class="grid size-11 place-items-center rounded-xl text-sm font-bold text-ink transition-colors hover:bg-brand-50 hover:text-brand-700"
                   aria-label="{{ __('site.a11y.switch_lang') }}">{{ __('site.lang.short') }}</a>
                @if ($phone)
                    <a href="{{ settings()->phoneHref() }}" class="btn btn-sm btn-outline hidden md:inline-flex" aria-label="{{ __('site.a11y.call_us', ['phone' => $phone]) }}">
                        <x-icon name="phone" />
                        <span class="xl:hidden 2xl:inline">{{ __('site.cta.call') }}</span>
                    </a>
                @endif
                <a href="{{ lroute('contact') }}" class="btn btn-sm btn-primary hidden sm:inline-flex">{{ __('site.cta.start') }}</a>
                <button type="button" class="grid size-11 place-items-center rounded-xl text-ink transition-colors hover:bg-brand-50 xl:hidden"
                        aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('site.a11y.open_menu') }}" data-menu-open>
                    <x-icon name="menu" class="size-6" />
                </button>
            </div>
        </div>
    </div>
</header>

{{-- Mobile menu --}}
<div id="mobile-menu" class="mobile-menu" role="dialog" aria-modal="true" aria-label="{{ __('site.a11y.menu') }}" data-menu>
    <div class="menu-backdrop" data-menu-close aria-hidden="true"></div>
    <div class="menu-panel">
        <div class="flex min-h-[4.75rem] items-center justify-between border-b border-line px-5 pt-3">
            <a href="{{ lroute('home') }}" class="flex items-center gap-2.5" aria-label="{{ __('site.a11y.home', ['name' => $siteName]) }}" data-menu-link>
                <x-site.logo />
            </a>
            <button type="button" class="grid size-11 place-items-center rounded-xl text-ink hover:bg-brand-50" aria-label="{{ __('site.a11y.close_menu') }}" data-menu-close>
                <x-icon name="close" class="size-6" />
            </button>
        </div>
        <nav class="flex-1 overflow-y-auto px-5 py-4" aria-label="{{ __('site.a11y.main_nav') }}">
            <ul>
                @foreach ($nav as $item)
                    <li>
                        <a class="mobile-link" href="{{ $item['url'] }}" data-menu-link
                           @if ($item['active']) aria-current="page" @endif
                           @if ($item['external']) target="_blank" rel="noopener" @endif>
                            <span @class(['text-brand-700' => $item['active']])>{{ $item['label'] }}</span>
                            <x-icon :name="$item['external'] ? 'external' : 'chevron'" @class(['size-5 text-body/50', 'flip-rtl' => ! $item['external']]) />
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>
        <div class="grid gap-3 border-t border-line px-5 py-5 pb-[max(1.25rem,env(safe-area-inset-bottom))]">
            <a href="{{ lroute('contact') }}" class="btn btn-primary btn-lg" data-menu-link>{{ __('site.cta.start') }}</a>
            @if (settings()->whatsappNumber())
                <a href="{{ settings()->whatsappUrl() }}" class="btn btn-whatsapp btn-lg" target="_blank" rel="noopener">
                    <x-icon name="whatsapp" />
                    <span>{{ __('site.cta.whatsapp') }}</span>
                </a>
            @endif
        </div>
    </div>
</div>
