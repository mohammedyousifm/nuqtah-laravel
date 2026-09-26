@php $intro = \App\Models\Section::get('services_intro'); @endphp

<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$intro?->tr('title') ?: __('site.nav.services')" :eyebrow="$intro?->tr('eyebrow')" :subtitle="$intro?->tr('subtitle')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.services'), lroute('services.index')]]" />
    <x-site.services :services="$services" :with-head="false" :surface="false" />
    <x-site.process :steps="$steps" />
    <div class="pt-16 md:pt-24"></div>
    <x-site.cta />
</x-layouts.site>
