@props(['project'])

@php $url = lroute('portfolio.show', $project); @endphp

<article class="work-card card card-hover group relative flex h-full flex-col overflow-hidden">
    <div class="work-thumb aspect-[800/540] overflow-hidden border-b border-line bg-surface">
        <x-media-img :media="$project->image" :alt="__('site.work.screenshot', ['name' => $project->tr('name')])"
                     sizes="(min-width: 75rem) 300px, (min-width: 64rem) 33vw, (min-width: 40rem) 50vw, 100vw"
                     class="size-full object-cover object-top" />
    </div>
    <div class="flex grow flex-col p-5">
        @if ($project->category)
            <span class="chip self-start">{{ $project->category->tr('name') }}</span>
        @endif
        <h3 class="mt-3 text-lg font-bold">
            {{-- Stretched link: the whole card is clickable, but only the title is announced --}}
            <a href="{{ $url }}" class="after:absolute after:inset-0 after:content-[''] focus-visible:outline-none">{{ $project->tr('name') }}</a>
        </h3>
        <p class="mt-1.5 grow text-sm leading-7">{{ $project->tr('short') }}</p>
        <span class="mt-4 inline-flex min-h-6 items-center gap-1.5 self-start text-sm font-semibold text-brand-700" aria-hidden="true">
            {{ __('site.cta.view_project') }}<x-icon name="arrow" class="size-4 flip-rtl" />
        </span>
    </div>
</article>
