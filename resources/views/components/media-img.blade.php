{{--
    Responsive image from the media library.
    <x-media-img :media="$project->image" sizes="(min-width: 64rem) 25vw, 100vw" class="..." />
    alt: explicit alt wins (pass alt="" for decorative images); otherwise the media's localized
    alt text, then `fallback` (e.g. the page title) so content images never ship without alt text.
--}}
@props(['media' => null, 'sizes' => '100vw', 'alt' => null, 'fallback' => null, 'eager' => false])

@if ($media)
    <img
        src="{{ $media->srcset() ? $media->urlFor(960) : $media->url() }}"
        @if ($media->srcset()) srcset="{{ $media->srcset() }}" sizes="{{ $sizes }}" @endif
        @if ($media->width) width="{{ $media->width }}" height="{{ $media->height }}" @endif
        alt="{{ $alt ?? ($media->alt() ?: (string) $fallback) }}"
        @if ($eager) fetchpriority="high" @else loading="lazy" @endif
        decoding="async"
        {{ $attributes }}
    >
@endif
