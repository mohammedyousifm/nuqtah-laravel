@props(['testimonial'])

@php
    $role = collect([$testimonial->tr('position'), $testimonial->tr('company')])->filter()->implode(' — ');
    $colors = ['bg-brand-600', 'bg-purple-600', 'bg-navy-700', 'bg-cyan-700', 'bg-emerald-700'];
@endphp

<figure class="card flex h-full flex-col p-6 md:p-7">
    <div class="flex items-center justify-between">
        <div class="flex gap-0.5 text-star" role="img" aria-label="{{ __('site.a11y.rating', ['n' => $testimonial->rating]) }}">
            @for ($i = 1; $i <= 5; $i++)
                <x-icon name="star" @class(['size-5', 'opacity-25' => $i > $testimonial->rating]) />
            @endfor
        </div>
        <x-icon name="quote" class="size-8 text-brand-100" />
    </div>
    <blockquote class="mt-4 grow text-base leading-8 text-ink">«{{ $testimonial->tr('body') }}»</blockquote>
    <figcaption class="mt-6 flex items-center gap-3 border-t border-line pt-5">
        @if ($testimonial->avatar)
            <x-media-img :media="$testimonial->avatar" alt="" sizes="48px" class="size-12 shrink-0 rounded-full object-cover" />
        @else
            <span class="grid size-12 shrink-0 place-items-center rounded-full font-bold text-white {{ $colors[$testimonial->id % count($colors)] }}" aria-hidden="true">{{ $testimonial->initial() }}</span>
        @endif
        <span class="min-w-0 grow">
            <cite class="block font-bold text-ink not-italic">{{ $testimonial->tr('name') }}</cite>
            @if ($role)
                <span class="block truncate text-sm">{{ $role }}</span>
            @endif
        </span>
        @if ($testimonial->logo)
            <x-media-img :media="$testimonial->logo" alt="" sizes="80px" class="h-7 w-auto shrink-0 opacity-50 grayscale" />
        @endif
    </figcaption>
</figure>
