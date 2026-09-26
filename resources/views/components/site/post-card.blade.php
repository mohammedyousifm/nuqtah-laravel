@props(['post'])

<article class="card card-hover group relative flex h-full flex-col overflow-hidden">
    <div class="aspect-[16/10] overflow-hidden bg-surface">
        @if ($post->image)
            <x-media-img :media="$post->image" alt="" sizes="(min-width: 64rem) 400px, (min-width: 48rem) 50vw, 100vw"
                         class="size-full object-cover transition-transform duration-700 group-hover:scale-105" />
        @else
            <div class="grid size-full place-items-center bg-linear-to-br from-brand-50 to-brand-100 text-brand-300"><x-icon name="file" class="size-12" /></div>
        @endif
    </div>
    <div class="flex grow flex-col p-6">
        <p class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
            @if ($post->category)
                <span class="chip">{{ $post->category->tr('name') }}</span>
            @endif
            <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->locale(app()->getLocale())->translatedFormat('j F Y') }}</time>
            <span class="flex items-center gap-1"><x-icon name="clock" class="size-4" />{{ trans_choice('site.blog.minutes', $post->readingMinutes(), ['n' => $post->readingMinutes()]) }}</span>
        </p>
        <h3 class="mt-3 text-lg font-bold">
            <a href="{{ lroute('blog.show', $post) }}" class="after:absolute after:inset-0 after:content-[''] focus-visible:outline-none">{{ $post->tr('title') }}</a>
        </h3>
        <p class="mt-2 grow text-[0.9375rem]">{{ $post->summary() }}</p>
        <span class="mt-4 inline-flex items-center gap-1.5 self-start text-sm font-semibold text-brand-700" aria-hidden="true">
            {{ __('site.blog.read') }}<x-icon name="arrow" class="size-4 flip-rtl" />
        </span>
    </div>
</article>
