{{-- Conversion banner. Content: Dashboard → Section texts → cta (image = background photo). --}}
@php $cta = \App\Models\Section::get('cta'); @endphp

@if ($cta && $cta->is_visible)
    <section class="pb-16 md:pb-24" aria-labelledby="cta-title">
        <div class="container-x">
            <div class="relative isolate overflow-hidden rounded-[2rem] bg-navy-900 px-6 py-12 text-white xs:px-8 md:px-12 md:py-16 lg:px-16" data-reveal>
                @if ($cta->image)
                    <x-media-img :media="$cta->image" alt="" sizes="(min-width: 80rem) 1216px, 100vw" class="absolute inset-0 -z-20 size-full object-cover opacity-40" />
                @endif
                <div class="absolute inset-0 -z-10 bg-linear-to-l from-navy-950 via-navy-900/95 to-navy-900/40 ltr:bg-linear-to-r" aria-hidden="true"></div>
                <div class="bg-grid absolute inset-0 -z-10 opacity-50" aria-hidden="true"></div>
                <div class="max-w-2xl">
                    <h2 id="cta-title" class="text-[1.75rem] font-bold !text-white xs:text-3xl md:text-4xl lg:text-[2.75rem]">{!! $cta->titleHtml('text-brand-300') !!}</h2>
                    @if ($subtitle = $cta->tr('subtitle'))
                        <p class="mt-4 text-base text-white/75 md:text-lg">{{ $subtitle }}</p>
                    @endif
                    <div class="mt-8 flex flex-col gap-3 xs:flex-row xs:flex-wrap">
                        @if ($text = $cta->tr('primary_text'))
                            <a href="{{ $cta->primary_url ?: lroute('contact') }}" class="btn btn-primary btn-lg">
                                <span>{{ $text }}</span>
                                <x-icon name="arrow" class="flip-rtl" />
                            </a>
                        @endif
                        @if ($text = $cta->tr('secondary_text'))
                            <a href="{{ $cta->secondary_url ?: 'mailto:'.settings()->get('email') }}" class="btn btn-light btn-lg">
                                <x-icon name="mail" />
                                <span>{{ $text }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
