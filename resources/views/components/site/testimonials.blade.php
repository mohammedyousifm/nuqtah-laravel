{{-- Testimonials carousel (native scroll-snap + resources/js/site/carousel.js). --}}
@props(['testimonials'])

@if ($testimonials->isNotEmpty())
    @php $intro = \App\Models\Section::get('testimonials_intro'); @endphp
    <section id="testimonials" class="section bg-surface" aria-labelledby="testimonials-title">
        <div class="container-x">
            <div class="mb-10 flex flex-col items-center gap-6 text-center md:mb-12 md:flex-row md:items-end md:justify-between md:text-start" data-reveal>
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ $intro?->tr('eyebrow') ?: __('site.nav.testimonials') }}</p>
                    <h2 id="testimonials-title" class="section-title">{!! $intro ? $intro->titleHtml('text-brand-600') : e(__('site.nav.testimonials')) !!}</h2>
                    @if ($subtitle = $intro?->tr('subtitle'))
                        <p class="section-lead">{{ $subtitle }}</p>
                    @endif
                </div>
                @if ($testimonials->count() > 1)
                    <div class="flex gap-2">
                        <button type="button" class="grid size-12 place-items-center rounded-full border border-line bg-white text-ink transition-colors hover:border-brand-600 hover:bg-brand-600 hover:text-white" aria-label="{{ __('site.testimonials.prev') }}" data-carousel-prev aria-controls="testimonial-track">
                            <x-icon name="arrow" class="size-5 flip-rtl rotate-180" />
                        </button>
                        <button type="button" class="grid size-12 place-items-center rounded-full border border-line bg-white text-ink transition-colors hover:border-brand-600 hover:bg-brand-600 hover:text-white" aria-label="{{ __('site.testimonials.next') }}" data-carousel-next aria-controls="testimonial-track">
                            <x-icon name="arrow" class="size-5 flip-rtl" />
                        </button>
                    </div>
                @endif
            </div>

            <div class="relative" data-carousel role="region" aria-roledescription="carousel" aria-label="{{ __('site.testimonials.region') }}"
                 data-label-slide="{{ __('site.testimonials.slide', ['n' => '{n}', 'total' => '{total}']) }}"
                 data-label-go-to="{{ __('site.testimonials.go_to', ['n' => '{n}']) }}"
                 data-label-pause="{{ __('site.testimonials.pause') }}"
                 data-label-play="{{ __('site.testimonials.play') }}">
                <ul id="testimonial-track" class="carousel-track -mx-2" tabindex="0" data-carousel-track>
                    @foreach ($testimonials as $testimonial)
                        <li class="carousel-slide" aria-roledescription="slide">
                            <x-site.testimonial-card :testimonial="$testimonial" />
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6 flex justify-center" data-carousel-dots></div>
            </div>
        </div>
    </section>
@endif
