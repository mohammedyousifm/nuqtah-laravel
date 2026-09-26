{{-- Latest articles on the homepage. Intro text: Dashboard → Section texts → blog_intro. --}}
@props(['posts'])

@if ($posts->isNotEmpty())
    <section id="blog" class="section" aria-labelledby="blog-title">
        <div class="container-x">
            <x-site.section-head :section="\App\Models\Section::get('blog_intro')" id="blog-title" :fallback="__('site.nav.blog')" />
            <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <li data-reveal data-delay="{{ $loop->index * 80 }}" @class(['md:col-span-2 lg:col-span-1' => $loop->last && $loop->count === 3])>
                        <x-site.post-card :post="$post" />
                    </li>
                @endforeach
            </ul>
            <div class="mt-10 text-center">
                <a href="{{ lroute('blog.index') }}" class="btn btn-outline">
                    <span>{{ __('site.blog.all') }}</span>
                    <x-icon name="arrow" class="flip-rtl" />
                </a>
            </div>
        </div>
    </section>
@endif
