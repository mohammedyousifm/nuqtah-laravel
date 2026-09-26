<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$title" :eyebrow="$current ? __('site.nav.blog') : $intro?->tr('eyebrow')" :subtitle="$current ? null : $intro?->tr('subtitle')" :crumbs="$crumbs" />

    <section class="section" aria-label="{{ __('site.nav.blog') }}">
        <div class="container-x">
            @if ($categories->count() > 1)
                <nav class="-mx-4 mb-8 overflow-x-auto px-4 pb-1 [scrollbar-width:none] md:mb-10" aria-label="{{ __('site.blog.categories') }}">
                    <ul class="mx-auto flex w-max gap-2">
                        <li><a href="{{ lroute('blog.index') }}" class="filter-btn inline-flex items-center" @if (! $current) aria-current="page" aria-pressed="true" @endif>{{ __('site.work.all') }}</a></li>
                        @foreach ($categories as $cat)
                            <li><a href="{{ lroute('blog.category', $cat) }}" class="filter-btn inline-flex items-center" @if ($current?->is($cat)) aria-current="page" aria-pressed="true" @endif>{{ $cat->tr('name') }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            @if ($posts->isEmpty())
                <p class="rounded-2xl border border-dashed border-line p-10 text-center">{{ __('site.blog.empty') }}</p>
            @else
                <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <li data-reveal data-delay="{{ ($loop->index % 3) * 80 }}"><x-site.post-card :post="$post" /></li>
                    @endforeach
                </ul>

                @if ($posts->hasPages())
                    <nav class="mt-12 flex items-center justify-center gap-3" aria-label="{{ __('site.blog.pagination') }}">
                        @if ($posts->previousPageUrl())
                            <a href="{{ $posts->previousPageUrl() }}" rel="prev" class="btn btn-outline"><x-icon name="arrow" class="flip-rtl rotate-180" />{{ __('site.blog.newer') }}</a>
                        @endif
                        <span class="text-sm">{{ __('site.blog.page', ['current' => $posts->currentPage(), 'last' => $posts->lastPage()]) }}</span>
                        @if ($posts->nextPageUrl())
                            <a href="{{ $posts->nextPageUrl() }}" rel="next" class="btn btn-outline">{{ __('site.blog.older') }}<x-icon name="arrow" class="flip-rtl" /></a>
                        @endif
                    </nav>
                @endif
            @endif
        </div>
    </section>

    <x-site.cta />
</x-layouts.site>
