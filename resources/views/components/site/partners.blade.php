{{-- "Partners in our success": client companies taken from published testimonials (logo if uploaded).
@props(['testimonials'])

@php
    $companies = $testimonials->filter(fn ($t) => $t->logo || $t->tr('company'))->unique(fn ($t) => $t->tr('company'));
@endphp

@if ($companies->isNotEmpty())
    <section class="pt-14 pb-4 md:pt-16" aria-labelledby="partners-title">
        <div class="container-x">
            <h2 id="partners-title" class="text-center text-sm font-semibold !text-body">{{ __('site.partners') }}</h2>
            <ul class="mt-6 flex flex-wrap items-center justify-center gap-x-10 gap-y-5 text-ink/45 md:gap-x-14">
                @foreach ($companies as $t)
                    <li>
                        @if ($t->logo)
                            <x-media-img :media="$t->logo" :alt="$t->tr('company')" sizes="160px" class="h-9 w-auto opacity-60 grayscale transition hover:opacity-100 hover:grayscale-0" />
                        @else
                            <span class="text-xl font-bold">{{ $t->tr('company') }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif --}}
