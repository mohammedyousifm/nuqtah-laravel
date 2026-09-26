@php $intro = \App\Models\Section::get('contact'); @endphp

<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="__('site.nav.contact')" :subtitle="$intro?->tr('subtitle')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.contact'), lroute('contact')]]" />
    <x-site.contact />
</x-layouts.site>
