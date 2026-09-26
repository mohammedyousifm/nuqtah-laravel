{{-- Brand logo: uploaded logo from Site Settings, or the built-in mark. Links using it carry an aria-label with the site name. --}}
@props(['dark' => false, 'size' => 'md'])

@php
    $logo = settings()->media('logo_id');
    $name = settings()->tr('site_name');
@endphp

@if ($logo)
    <img src="{{ $logo->url() }}" alt="{{ $name }}" @if ($logo->width) width="{{ $logo->width }}" height="{{ $logo->height }}" @endif
         class="{{ $size === 'lg' ? 'h-11' : 'h-10' }} w-auto">
@else
    <svg class="{{ $size === 'lg' ? 'h-12 w-21' : 'h-10 w-18' }} shrink-0" aria-hidden="true"><use href="#logo-mark"/></svg>
@endif
