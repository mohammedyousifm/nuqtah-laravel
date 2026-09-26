<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$service->tr('title')" :subtitle="$service->tr('short')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.services'), lroute('services.index')], [$service->tr('title'), lroute('services.show', $service)]]">
        <div class="mt-8 flex flex-col gap-3 xs:flex-row xs:flex-wrap">
            <a href="{{ lroute('contact', ['service' => $service->slug]) }}" class="btn btn-primary btn-lg">
                <span>{{ __('site.cta.request_this_service') }}</span>
                <x-icon name="arrow" class="flip-rtl" />
            </a>
            @if (settings()->whatsappNumber())
                <a href="{{ settings()->whatsappUrl($service->tr('title')) }}" target="_blank" rel="noopener" class="btn btn-light btn-lg">
                    <x-icon name="whatsapp" />
                    <span>{{ __('site.cta.whatsapp') }}</span>
                </a>
            @endif
        </div>
    </x-site.page-hero>

    <section class="section">
        <div class="container-x grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
            <article class="min-w-0">
                @if ($service->image)
                    <div class="mb-8 overflow-hidden rounded-3xl bg-surface">
                        <x-media-img :media="$service->image" :fallback="$service->tr('title')" sizes="(min-width: 64rem) 760px, 100vw" class="aspect-[16/9] w-full object-cover" />
                    </div>
                @endif
                <div class="prose-nw">
                    {!! rich_text($service->tr('description')) !!}
                </div>
            </article>

            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="card p-6">
                    <span class="icon-tile"><x-icon :name="$service->icon" /></span>
                    <h2 class="mt-4 text-lg font-bold">{{ __('site.services.other') }}</h2>
                    <ul class="mt-4 divide-y divide-line">
                        @foreach ($others as $other)
                            <li>
                                <a href="{{ lroute('services.show', $other) }}" class="group flex min-h-12 items-center justify-between gap-3 py-2 font-semibold text-ink transition-colors hover:text-brand-700">
                                    <span class="flex items-center gap-3"><x-icon :name="$other->icon" class="size-5 text-brand-600" />{{ $other->tr('title') }}</span>
                                    <x-icon name="chevron" class="size-4 flip-rtl text-body/50" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ lroute('services.index') }}" class="btn btn-outline mt-5 w-full">{{ __('site.cta.all_services') }}</a>
                </div>
            </aside>
        </div>
    </section>

    <x-site.faq :faqs="$faqs" :title="__('site.faq.service_title', ['service' => $service->tr('title')])" surface />

    @if ($projects->isNotEmpty())
        <section class="section" aria-labelledby="service-work-title">
            <div class="container-x">
                <div class="mb-10 flex flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-start">
                    <h2 id="service-work-title" class="section-title mt-0">{{ __('site.services.work') }}</h2>
                    <a href="{{ lroute('portfolio.index') }}" class="btn btn-outline">{{ __('site.cta.all_projects') }}<x-icon name="arrow" class="flip-rtl" /></a>
                </div>
                <ul class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <li data-reveal data-delay="{{ $loop->index * 80 }}"><x-site.portfolio-card :project="$project" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($posts->isNotEmpty())
        <section class="section bg-surface" aria-labelledby="service-posts-title">
            <div class="container-x">
                <div class="mb-10 flex flex-col items-center justify-between gap-4 text-center sm:flex-row sm:text-start">
                    <h2 id="service-posts-title" class="section-title mt-0">{{ __('site.services.articles') }}</h2>
                    <a href="{{ lroute('blog.index') }}" class="btn btn-outline">{{ __('site.blog.all') }}<x-icon name="arrow" class="flip-rtl" /></a>
                </div>
                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <li data-reveal data-delay="{{ $loop->index * 80 }}"><x-site.post-card :post="$post" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <div class="pt-16 md:pt-24"></div>
    <x-site.cta />
</x-layouts.site>
