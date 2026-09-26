<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$post->tr('title')" :eyebrow="$post->category?->tr('name')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [__('site.nav.blog'), lroute('blog.index')], [$post->tr('title'), lroute('blog.show', $post)]]">
        <p class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/70">
            <span class="flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /><time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale(app()->getLocale())->translatedFormat('j F Y') }}</time></span>
            <span class="flex items-center gap-1.5"><x-icon name="clock" class="size-4" />{{ trans_choice('site.blog.minutes', $post->readingMinutes(), ['n' => $post->readingMinutes()]) }}</span>
            @if ($post->author)
                <span class="flex items-center gap-1.5"><x-icon name="users" class="size-4" />{{ $post->author->name }}</span>
            @endif
        </p>
    </x-site.page-hero>

    <article class="section pt-0">
        <div class="container-x">
            @if ($post->image)
                <div class="mx-auto -mt-14 max-w-4xl overflow-hidden rounded-3xl border border-line bg-surface shadow-[0_30px_60px_-30px_rgb(5_11_26/0.35)] md:-mt-16">
                    <x-media-img :media="$post->image" :fallback="$post->tr('title')" eager sizes="(min-width: 56rem) 896px, 100vw" class="aspect-[16/9] w-full object-cover" />
                </div>
            @endif

            <div class="mx-auto mt-10 max-w-3xl">
                @if ($excerpt = $post->tr('excerpt'))
                    <p class="text-lg leading-9 font-medium text-ink md:text-xl">{{ $excerpt }}</p>
                @endif
                <div class="prose-nw mt-6 md:text-lg md:leading-9">
                    {!! rich_text($post->tr('body')) !!}
                </div>

                @php $services = \App\Models\Service::published()->ordered()->limit(4)->get(['id', 'slug', 'icon', 'title_ar', 'title_en']); @endphp
                @if ($services->isNotEmpty())
                    <aside class="mt-12 rounded-3xl border border-brand-100 bg-brand-50/60 p-6 md:p-8" aria-labelledby="post-services-title">
                        <h2 id="post-services-title" class="text-lg font-bold">{{ __('site.blog.services_box') }}</h2>
                        <ul class="mt-4 grid gap-2 sm:grid-cols-2">
                            @foreach ($services as $service)
                                <li>
                                    <a href="{{ lroute('services.show', $service) }}" class="flex min-h-12 items-center gap-3 rounded-xl bg-white px-4 py-2 font-semibold text-ink transition-colors hover:text-brand-700">
                                        <x-icon :name="$service->icon" class="size-5 text-brand-600" />{{ $service->tr('title') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </aside>
                @endif

                <div class="mt-6 flex flex-col gap-4 rounded-3xl bg-surface p-6 sm:flex-row sm:items-center sm:justify-between md:p-8">
                    <p class="font-bold text-ink">{{ __('site.blog.share') }}</p>
                    <div class="flex flex-wrap gap-2">
                        @php $shareUrl = urlencode(lroute('blog.show', $post)); $shareTitle = urlencode($post->tr('title')); @endphp
                        <a href="https://wa.me/?text={{ $shareTitle }}%20{{ $shareUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline" aria-label="WhatsApp"><x-icon name="whatsapp" /></a>
                        <a href="https://x.com/intent/post?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline" aria-label="X"><x-icon name="x" /></a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline" aria-label="LinkedIn"><x-icon name="linkedin" /></a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline" aria-label="Facebook"><x-icon name="facebook" /></a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="section bg-surface" aria-labelledby="related-title">
            <div class="container-x">
                <h2 id="related-title" class="section-title mt-0 text-center">{{ __('site.blog.related') }}</h2>
                <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        <li data-reveal data-delay="{{ $loop->index * 80 }}"><x-site.post-card :post="$item" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    <div class="pt-16 md:pt-24"></div>
    <x-site.cta />
</x-layouts.site>
