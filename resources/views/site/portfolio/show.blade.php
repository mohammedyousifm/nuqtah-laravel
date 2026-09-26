<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$project->tr('name')" :eyebrow="$project->category?->tr('name')" :subtitle="$project->tr('short')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.work'), lroute('portfolio.index')], [$project->tr('name'), lroute('portfolio.show', $project)]]" />

    <section class="section pt-0">
        <div class="container-x">
            @if ($project->image)
                <div class="-mt-14 overflow-hidden rounded-3xl border border-line bg-surface shadow-[0_30px_60px_-30px_rgb(5_11_26/0.35)] md:-mt-16">
                    <x-media-img :media="$project->image" :alt="__('site.work.screenshot', ['name' => $project->tr('name')])" eager
                                 sizes="(min-width: 80rem) 1216px, 100vw" class="w-full object-cover" />
                </div>
            @endif

            <div class="mt-12 grid gap-10 lg:grid-cols-[1.6fr_1fr] lg:gap-14">
                <article class="min-w-0">
                    <h2 class="text-2xl font-bold md:text-3xl">{{ __('site.work.details') }}</h2>
                    <div class="prose-nw mt-5">
                        {!! rich_text($project->tr('description') ?: $project->tr('short')) !!}
                    </div>

                    @if ($project->gallery->isNotEmpty())
                        <h2 class="mt-12 text-2xl font-bold">{{ __('site.work.gallery') }}</h2>
                        <ul class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($project->gallery as $media)
                                <li class="overflow-hidden rounded-2xl border border-line bg-surface">
                                    <a href="{{ $media->url() }}" target="_blank" rel="noopener">
                                        <x-media-img :media="$media" :fallback="$project->tr('name').' — '.$loop->iteration" sizes="(min-width: 64rem) 380px, (min-width: 40rem) 50vw, 100vw" class="w-full object-cover transition-transform duration-500 hover:scale-[1.02]" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </article>

                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <dl class="card divide-y divide-line p-6">
                        @if ($project->category)
                            <div class="pb-4"><dt class="text-sm">{{ __('site.work.category') }}</dt><dd class="mt-1 font-semibold text-ink">{{ $project->category->tr('name') }}</dd></div>
                        @endif
                        @if ($project->client_name)
                            <div class="py-4"><dt class="text-sm">{{ __('site.work.client') }}</dt><dd class="mt-1 font-semibold text-ink">{{ $project->client_name }}</dd></div>
                        @endif
                        @if ($project->technologies)
                            <div class="py-4">
                                <dt class="text-sm">{{ __('site.work.technologies') }}</dt>
                                <dd class="mt-2 flex flex-wrap gap-2" dir="ltr">
                                    @foreach ($project->technologies as $tech)
                                        <span class="chip">{{ $tech }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                        <div class="grid gap-3 pt-5">
                            @if ($project->project_url)
                                <a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="btn btn-primary">
                                    <x-icon name="external" /><span>{{ __('site.cta.visit_site') }}</span>
                                </a>
                            @endif
                            <a href="{{ lroute('contact') }}" class="btn btn-outline">{{ __('site.cta.similar_project') }}</a>
                        </div>
                    </dl>
                </aside>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section bg-surface" aria-labelledby="related-title">
            <div class="container-x">
                <h2 id="related-title" class="section-title mt-0 text-center">{{ __('site.work.related') }}</h2>
                <ul class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <li data-reveal data-delay="{{ $loop->index * 80 }}"><x-site.portfolio-card :project="$item" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <div class="pt-16 md:pt-24"></div>
    <x-site.cta />
</x-layouts.site>
