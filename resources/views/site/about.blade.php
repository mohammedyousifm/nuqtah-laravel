
<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="__('site.nav.about')" :subtitle="settings()->tr('tagline')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.about'), lroute('about')]]" />
    <x-site.stats :statistics="$statistics" />
    <x-site.about />
    <x-site.process :steps="$steps" />
    <x-site.testimonials :testimonials="$testimonials" />
    <div class="pt-16 md:pt-24"></div>
    <x-site.cta />
</x-layouts.site>
