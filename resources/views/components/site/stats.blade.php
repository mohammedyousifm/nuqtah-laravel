{{-- Statistics card. Content: Dashboard → Statistics. `overlap` pulls it up over the hero. --}}
@props(['statistics', 'overlap' => true])

@if ($statistics->isNotEmpty())
    @php $count = $statistics->count(); @endphp
    <section @class(['relative z-10', '-mt-16 lg:-mt-20' => $overlap, 'pt-12 md:pt-16' => ! $overlap]) aria-label="{{ __('site.a11y.stats') }}">
        <div class="container-x">
            <dl @class([
                'card grid grid-cols-2 divide-line p-2 shadow-[0_30px_60px_-30px_rgb(5_11_26/0.35)] md:divide-x md:p-4',
                'md:grid-cols-3' => $count === 3,
                'md:grid-cols-4' => $count >= 4,
            ]) data-reveal>
                @foreach ($statistics as $stat)
                    <div class="flex flex-col items-center gap-1 px-3 py-5 text-center md:py-6">
                        <dt class="order-2 text-sm font-medium text-body md:text-base">{{ $stat->tr('label') }}</dt>
                        <dd class="order-1 text-3xl font-bold text-ink md:text-4xl lg:text-5xl" dir="ltr">
                            @if ($stat->prefix)<span class="text-brand-600">{{ $stat->prefix }}</span>@endif<span data-counter="{{ $stat->value }}">{{ $stat->value }}</span>@if ($stat->suffix)<span class="text-brand-600">{{ $stat->suffix }}</span>@endif
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>
@endif
