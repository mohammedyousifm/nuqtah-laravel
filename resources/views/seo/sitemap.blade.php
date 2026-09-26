{!! '<?xml version="1.0" encoding="UTF-8"?>' !!}
@php
    use App\Http\Controllers\SeoFilesController;
    use App\Support\Localization;
    $locales = array_keys(Localization::LOCALES);
    $default = settings()->get('default_locale', 'ar');
@endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
@foreach ($entries as $entry)
@foreach ($locales as $locale)
    <url>
        <loc>{{ route("{$locale}.{$entry['route']}", $entry['params']) }}</loc>
@foreach ($locales as $alt)
        <xhtml:link rel="alternate" hreflang="{{ $alt }}" href="{{ route("{$alt}.{$entry['route']}", $entry['params']) }}"/>
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ route("{$default}.{$entry['route']}", $entry['params']) }}"/>
@if ($entry['updated'])
        <lastmod>{{ $entry['updated']->toAtomString() }}</lastmod>
@endif
@foreach ($entry['images'] as $image)
        <image:image>
            <image:loc>{{ SeoFilesController::imageUrl($image) }}</image:loc>
        </image:image>
@endforeach
    </url>
@endforeach
@endforeach
</urlset>
