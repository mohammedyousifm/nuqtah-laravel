<x-layouts.site :seo="$seo">
    <x-site.hero />
    <x-site.stats :statistics="$statistics" />
    <x-site.partners :testimonials="$testimonials" />
    <x-site.about />
    <x-site.services :services="$services" />
    <x-site.process :steps="$steps" />

    <section id="work" class="section" aria-labelledby="work-title">
        <div class="container-x">
            <x-site.section-head :section="\App\Models\Section::get('portfolio_intro')" id="work-title" :fallback="__('site.nav.work')" />
            <livewire:site.portfolio-grid :limit="8" />
            <div class="mt-10 text-center">
                <a href="{{ lroute('portfolio.index') }}" class="btn btn-outline">
                    <span>{{ __('site.cta.all_projects') }}</span>
                    <x-icon name="arrow" class="flip-rtl" />
                </a>
            </div>
        </div>
    </section>

    <x-site.testimonials :testimonials="$testimonials" />
    <x-site.blog :posts="$posts" />
    <x-site.faq :faqs="$faqs" :surface="$posts->isNotEmpty()" />
    <div class="pt-16 md:pt-24"></div>
    <x-site.cta />
    <x-site.contact />
</x-layouts.site>
