{{-- Centered section heading driven by a dashboard Section (eyebrow / title / subtitle). --}}
@props(['section' => null, 'id' => null, 'dark' => false, 'fallback' => null])

@if ($section || $fallback)
    <div {{ $attributes->merge(['class' => 'section-head']) }} data-reveal>
        @if ($eyebrow = $section?->tr('eyebrow') ?? $fallback)
            <p @class(['eyebrow', 'eyebrow-dark' => $dark])>{{ $eyebrow }}</p>
        @endif
        <h2 @if ($id) id="{{ $id }}" @endif @class(['section-title', '!text-white' => $dark])>
            {!! $section ? $section->titleHtml('text-brand-600') : e($fallback) !!}
        </h2>
        @if ($subtitle = $section?->tr('subtitle'))
            <p @class(['section-lead', 'text-white/65' => $dark])>{{ $subtitle }}</p>
        @endif
    </div>
@endif
