{{--
    About block. Content: Dashboard → About.
    image = main photo, image2 = overlapping photo, secondary_text + subtitle = the badge on the photo.
--}}
@props(['headingLevel' => 'h2'])

@php
    $about = \App\Models\Section::get('about');
@endphp

@if ($about && $about->is_visible)
    <section id="about" class="section" aria-labelledby="about-title">
        <div class="container-x grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div data-reveal>
                @if ($eyebrow = $about->tr('eyebrow'))
                    <p class="eyebrow">{{ $eyebrow }}</p>
                @endif
                <{{ $headingLevel }} id="about-title" class="section-title">{!! $about->titleHtml('text-brand-600') !!}</{{ $headingLevel }}>
                <div class="mt-5 space-y-4 text-base md:text-lg">
                    @foreach (preg_split("/\R{2,}/", trim((string) $about->tr('body'))) as $paragraph)
                        @if ($paragraph !== '')
                            <p>{{ $paragraph }}</p>
                        @endif
                    @endforeach
                </div>

                @if ($about->items->isNotEmpty())
                    <ul class="mt-8 grid gap-3 xs:grid-cols-2">
                        @foreach ($about->items as $item)
                            <li @class(['flex items-center gap-3 rounded-2xl border border-line p-3 transition-colors hover:border-brand-200',
                                        'xs:col-span-2' => $loop->last && $loop->count % 2 === 1])>
                                <span class="icon-tile size-11"><x-icon :name="$item->icon ?: 'check-circle'" /></span>
                                <span class="font-semibold text-ink">{{ $item->tr('title') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if ($text = $about->tr('primary_text'))
                    <a href="{{ $about->primary_url ?: lroute('services.index') }}" class="btn btn-primary mt-8">
                        <span>{{ $text }}</span>
                        <x-icon name="arrow" class="flip-rtl" />
                    </a>
                @endif
            </div>

            @if ($about->image)
                <div class="relative pb-10 sm:pb-16 lg:ps-6">
                    <div class="overflow-hidden rounded-3xl bg-surface" data-reveal="image">
                        <x-media-img :media="$about->image" sizes="(min-width: 64rem) 600px, (min-width: 40rem) 90vw, 100vw" class="aspect-[4/3] w-full object-cover" />
                    </div>
                    @if ($about->image2)
                        <div class="absolute end-0 bottom-0 w-[42%] overflow-hidden rounded-2xl border-4 border-white shadow-[var(--shadow-float)] sm:rounded-3xl sm:border-[6px]" data-reveal data-delay="150">
                            <x-media-img :media="$about->image2" sizes="(min-width: 64rem) 260px, 42vw" class="aspect-[4/5] w-full object-cover" />
                        </div>
                    @endif
                    @if ($badge = $about->tr('secondary_text'))
                        <div class="float-badge absolute start-0 bottom-2 sm:bottom-6" data-reveal data-delay="250">
                            <span class="icon-tile size-11 bg-brand-600 text-white ring-brand-600"><x-icon name="rocket" /></span>
                            <span>
                                <strong class="block text-base font-bold text-ink">{{ $badge }}</strong>
                                @if ($caption = $about->tr('subtitle'))
                                    <span class="block text-xs text-body">{{ $caption }}</span>
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endif
