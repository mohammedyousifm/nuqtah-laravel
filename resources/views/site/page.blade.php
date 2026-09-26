<x-layouts.site :seo="$seo">
    <x-site.page-hero :title="$page->tr('title')"
                      :crumbs="[[__('site.nav.home'), lroute('home')], [$page->tr('title'), lroute('page', $page)]]" />
    <section class="section bg-surface">
        <div class="container-x">
            <article class="card mx-auto max-w-3xl p-6 xs:p-8 md:p-12">
                <p class="text-sm font-semibold text-brand-700">{{ __('site.page.updated', ['date' => $page->updated_at->translatedFormat('F Y')]) }}</p>
                <div class="prose-nw mt-6">
                    {!! rich_text($page->tr('body')) !!}
                </div>
            </article>
        </div>
    </section>
</x-layouts.site>
