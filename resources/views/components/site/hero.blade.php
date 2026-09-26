{{--
    Homepage hero. Content: Dashboard → Hero.
    image  = full-bleed background on desktop (≥1200px)
    image2 = optional crop shown as a banner under the text on phones/tablets (falls back to image)
--}}
@php
    $hero = \App\Models\Section::get('hero');
    $desktop = $hero?->image;
    $mobile = $hero?->image2 ?? $desktop;
@endphp

@if ($hero && $hero->is_visible)
    @push('preload')
        @if ($mobile)
            <link rel="preload" as="image" type="image/webp" href="{{ $mobile->urlFor(960) }}" @if ($mobile->srcset()) imagesrcset="{{ $mobile->srcset() }}" imagesizes="100vw" @endif media="(max-width: 74.99rem)" fetchpriority="high">
        @endif
        @if ($desktop)
            <link rel="preload" as="image" type="image/webp" href="{{ $desktop->url() }}" @if ($desktop->srcset()) imagesrcset="{{ $desktop->srcset() }}" imagesizes="100vw" @endif media="(min-width: 75rem)" fetchpriority="high">
        @endif
    @endpush

    <section id="top" class="relative isolate flex flex-col overflow-hidden bg-navy-950 text-white xl:block" aria-labelledby="hero-title">
        @if ($desktop)
            <div class="relative order-2 xl:absolute xl:inset-0 xl:-z-10">
                <picture>
                    <source media="(min-width: 75rem)" srcset="{{ $desktop->srcset() ?: $desktop->url() }}" sizes="100vw">
                    <img src="{{ $mobile->urlFor(960) }}" @if ($mobile->srcset()) srcset="{{ $mobile->srcset() }}" sizes="100vw" @endif
                         @if ($mobile->width) width="{{ $mobile->width }}" height="{{ $mobile->height }}" @endif
                         fetchpriority="high" decoding="async"
                         class="aspect-[4/3] w-full object-cover object-left md:aspect-[16/9] xl:aspect-auto xl:h-full"
                         alt="{{ $desktop->alt() }}">
                </picture>
                <div class="absolute inset-x-0 top-0 h-1/3 bg-linear-to-b from-navy-950 to-transparent xl:hidden" aria-hidden="true"></div>
                <div class="hero-shade absolute inset-0 hidden xl:block" aria-hidden="true"></div>
                <div class="absolute inset-x-0 bottom-0 h-40 bg-linear-to-t from-navy-950/90 to-transparent" aria-hidden="true"></div>
            </div>
        @else
            <div class="bg-grid absolute inset-0 -z-10 [mask-image:radial-gradient(ellipse_at_top,black_30%,transparent_75%)]" aria-hidden="true"></div>
            <div class="absolute -top-40 start-1/3 -z-10 size-[36rem] rounded-full bg-brand-600/30 blur-[120px]" aria-hidden="true"></div>
        @endif

        <div class="container-x relative order-1 pt-32 pb-10 md:pt-40 xl:flex xl:min-h-[max(46rem,54vw)] xl:items-center xl:pt-28 xl:pb-32 2xl:min-h-[52rem]">
            <div class="max-w-2xl xl:w-[44%] xl:max-w-none ltr:xl:ms-auto">
                @if ($eyebrow = $hero->tr('eyebrow'))
                    <p class="eyebrow eyebrow-dark">{{ $eyebrow }}</p>
                @endif
                <h1 id="hero-title" class="mt-5 text-[2.125rem] font-bold !text-white xs:text-[2.5rem] md:text-5xl xl:text-[3.5rem]">
                    {!! $hero->titleHtml('bg-linear-to-l from-brand-300 to-cyan-300 bg-clip-text text-transparent ltr:bg-linear-to-r') !!}
                </h1>
                @if ($subtitle = $hero->tr('subtitle'))
                    <p class="mt-5 max-w-xl text-base text-white/80 md:text-lg">{{ $subtitle }}</p>
                @endif

                <div class="mt-8 flex flex-col gap-3 xs:flex-row xs:flex-wrap">
                    @if ($text = $hero->tr('primary_text'))
                        <a href="{{ $hero->primary_url ?: lroute('contact') }}" class="btn btn-primary btn-lg">
                            <span>{{ $text }}</span>
                            <x-icon name="arrow" class="flip-rtl" />
                        </a>
                    @endif
                    @if ($text = $hero->tr('secondary_text'))
                        <a href="{{ $hero->secondary_url ?: lroute('contact', ['service' => 'consultation']) }}" class="btn btn-light btn-lg" data-service-pick="consultation">
                            <x-icon name="calendar" />
                            <span>{{ $text }}</span>
                        </a>
                    @endif
                </div>

                @if ($hero->items->isNotEmpty())
                    <ul class="mt-7 flex flex-wrap gap-x-6 gap-y-2 text-sm text-white/85">
                        @foreach ($hero->items as $item)
                            <li class="flex items-center gap-2"><x-icon :name="$item->icon ?: 'check-circle'" class="size-5 text-cyan-300" /><span>{{ $item->tr('title') }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>
@endif
