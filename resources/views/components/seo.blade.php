{{--
    SEO head tags. Usage: <x-seo :seo="$seo" />  (see App\Support\Seo)
--}}
@props(['seo'])

@php
    use App\Support\Localization;
    use App\Support\Seo;

    $title = $seo->fullTitle();
    $description = $seo->resolvedDescription();
    $image = $seo->resolvedImage();
    $imageUrl = $seo->imageUrl();
    $locale = app()->getLocale();
    $ogLocales = ['ar' => 'ar_SA', 'en' => 'en_US'];
    $siteName = settings()->tr('site_name');
    $twitterSite = $seo->twitterSite();
    $hasRoute = (bool) request()->route()?->getName();
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $seo->noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $seo->canonicalUrl() }}">
@if ($hasRoute && ! $seo->noindex)
    @foreach (array_keys(Localization::LOCALES) as $alt)
        <link rel="alternate" hreflang="{{ $alt }}" href="{{ Localization::switchUrl($alt) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ Localization::switchUrl(settings()->get('default_locale', 'ar')) }}">
@endif
@if ($hasRoute)
    <link rel="alternate" type="application/rss+xml" title="{{ $siteName }} — {{ __('site.nav.blog') }}" href="{{ lroute('blog.feed') }}">
@endif
@if ($verify = settings()->get('google_site_verification'))
    <meta name="google-site-verification" content="{{ $verify }}">
@endif
@if ($verify = settings()->get('bing_site_verification'))
    <meta name="msvalidate.01" content="{{ $verify }}">
@endif

<meta property="og:type" content="{{ $seo->type }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $ogLocales[$locale] }}">
@foreach ($ogLocales as $code => $ogLocale)
    @if ($code !== $locale)
        <meta property="og:locale:alternate" content="{{ $ogLocale }}">
    @endif
@endforeach
<meta property="og:url" content="{{ $seo->canonicalUrl() }}">
<meta property="og:title" content="{{ $seo->ogTitle ?: $title }}">
<meta property="og:description" content="{{ $seo->ogDescription ? Seo::cleanText($seo->ogDescription, 200) : $description }}">
@if ($imageUrl)
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta property="og:image:type" content="{{ $image->mime_type }}">
    @if ($image->width)
        @php $ogWidth = min(1200, $image->width); @endphp
        <meta property="og:image:width" content="{{ $ogWidth }}">
        <meta property="og:image:height" content="{{ (int) round($image->height * $ogWidth / $image->width) }}">
    @endif
    <meta property="og:image:alt" content="{{ $image->alt() ?: ($seo->ogTitle ?: $title) }}">
@endif
@foreach ($seo->article as $property => $value)
    <meta property="article:{{ $property }}" content="{{ $value }}">
@endforeach
<meta name="twitter:card" content="{{ $imageUrl ? 'summary_large_image' : 'summary' }}">
@if ($twitterSite)
    <meta name="twitter:site" content="{{ $twitterSite }}">
@endif
<meta name="twitter:title" content="{{ $seo->ogTitle ?: $title }}">
<meta name="twitter:description" content="{{ $description }}">
@if ($imageUrl)
    <meta name="twitter:image" content="{{ $imageUrl }}">
    <meta name="twitter:image:alt" content="{{ $image->alt() ?: $title }}">
@endif

<script type="application/ld+json">{!! json_encode(Seo::siteGraph(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@foreach ($seo->schema as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endforeach
