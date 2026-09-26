@php
    // Error pages render outside the localized route groups: pick the language from the URL.
    app()->setLocale(request()->segment(1) === 'en' ? 'en' : 'ar');
    $seo = \App\Support\Seo::make(__('site.errors.404_title'));
    $seo->noindex = true;
@endphp

<x-layouts.site :seo="$seo">
    <section class="relative isolate overflow-hidden bg-navy-900 pt-40 pb-28 text-center text-white">
        <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)]" aria-hidden="true"></div>
        <div class="container-x">
            <p class="text-7xl font-bold text-brand-400 md:text-8xl" dir="ltr">404</p>
            <h1 class="mt-4 text-3xl font-bold !text-white md:text-4xl">{{ __('site.errors.404_title') }}</h1>
            <p class="mx-auto mt-4 max-w-lg text-white/75">{{ __('site.errors.404_text') }}</p>
            <div class="mt-8 flex flex-col justify-center gap-3 xs:flex-row">
                <a href="{{ lroute('home') }}" class="btn btn-primary btn-lg">{{ __('site.cta.back_home') }}</a>
                <a href="{{ lroute('contact') }}" class="btn btn-light btn-lg">{{ __('site.nav.contact') }}</a>
            </div>
        </div>
    </section>
</x-layouts.site>
