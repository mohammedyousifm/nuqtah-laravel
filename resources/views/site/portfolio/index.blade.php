@php $intro = \App\Models\Section::get('portfolio_intro'); @endphp

<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$intro?->tr('title') ?: __('site.nav.work')" :eyebrow="$intro?->tr('eyebrow')" :subtitle="$intro?->tr('subtitle')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.work'), lroute('portfolio.index')]]" />
    <section class="section" aria-label="{{ __('site.nav.work') }}">
        <div class="container-x">
            <livewire:site.portfolio-grid />
        </div>
    </section>
    <x-site.cta />
</x-layouts.site>
