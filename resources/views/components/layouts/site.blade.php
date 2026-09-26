@props(['seo', 'bodyClass' => ''])
@php
    use App\Support\Localization;

    $favicon = settings()->media('favicon_id');
    $gtm = settings()->get('google_tag_manager_id');
    $ga = settings()->get('google_analytics_id');
@endphp
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ Localization::dir() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0a1530">
    <x-seo :seo="$seo" />

    <link rel="icon" href="{{ $favicon ? $favicon->url() : asset('favicon.svg') }}" type="{{ $favicon?->mime_type ?? 'image/svg+xml' }}">
    <link rel="icon" href="{{ asset('favicon-32.png') }}" sizes="32x32" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <link rel="preload" href="{{ Vite::asset('resources/fonts/plex-arabic-700-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/plex-arabic-400-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    @stack('preload')
    @vite(['resources/css/site.css', 'resources/js/site.js'])

    @if ($gtm)
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@json($gtm));</script>
    @elseif ($ga)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($ga) }}"></script>
        <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',@json($ga));</script>
    @endif
</head>
<body class="{{ $bodyClass }}">
    @if ($gtm)
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtm) }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif
    <x-icon-sprite />

    <a href="#main" class="sr-only z-[60] rounded-lg bg-brand-600 px-4 py-3 font-semibold text-white focus:not-sr-only focus:fixed focus:start-4 focus:top-4">{{ __('site.a11y.skip') }}</a>

    <x-site.header />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site.footer />
    <x-site.whatsapp-float />

</body>
</html>
