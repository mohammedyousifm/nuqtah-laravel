{{-- Banner for inner pages with breadcrumbs. --}}
@props(['title', 'subtitle' => null, 'eyebrow' => null, 'crumbs' => []])

<section class="relative isolate overflow-hidden bg-navy-900 pt-32 pb-24 text-white md:pt-40 md:pb-28">
    <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)]" aria-hidden="true"></div>
    <div class="absolute -top-40 start-1/3 -z-10 size-[32rem] rounded-full bg-brand-600/30 blur-[120px]" aria-hidden="true"></div>
    <div class="container-x">
        @if ($crumbs)
            <nav aria-label="{{ __('site.a11y.breadcrumbs') }}">
                <ol class="flex flex-wrap items-center gap-1.5 text-sm text-white/60">
                    @foreach ($crumbs as [$label, $url])
                        <li class="flex items-center gap-1.5">
                            @if (! $loop->last)
                                <a href="{{ $url }}" class="transition-colors hover:text-white">{{ $label }}</a>
                                <x-icon name="chevron" class="size-4 flip-rtl" />
                            @else
                                <span aria-current="page" class="text-white/90">{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </nav>
        @endif
        @if ($eyebrow)
            <p class="eyebrow eyebrow-dark mt-6">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-4 max-w-3xl text-3xl font-bold !text-white xs:text-4xl md:text-5xl">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-base text-white/75 md:text-lg">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
