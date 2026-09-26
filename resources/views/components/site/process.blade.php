{{-- How we work. Steps: Dashboard → Process (any number of steps; 5 fit one row on desktop). --}}
@props(['steps'])

@if ($steps->isNotEmpty())
    @php $cols = min($steps->count(), 5); @endphp
    <section id="process" class="section relative isolate overflow-hidden bg-navy-900 text-white/70" aria-labelledby="process-title">
        <div class="bg-grid absolute inset-0 -z-10 opacity-60 [mask-image:linear-gradient(black,transparent)]" aria-hidden="true"></div>
        <div class="absolute -bottom-32 start-1/2 -z-10 h-72 w-[48rem] -translate-x-1/2 rounded-full bg-brand-600/20 blur-[100px] rtl:translate-x-1/2" aria-hidden="true"></div>
        <div class="container-x">
            <x-site.section-head :section="\App\Models\Section::get('process_intro')" id="process-title" dark :fallback="__('site.nav.process')" />

            <ol @class([
                'steps mx-auto max-w-xl lg:max-w-none',
                'lg:grid-cols-2' => $cols === 2, 'lg:grid-cols-3' => $cols === 3,
                'lg:grid-cols-4' => $cols === 4, 'lg:grid-cols-5' => $cols === 5,
            ])>
                @foreach ($steps as $step)
                    <li class="step" data-reveal data-delay="{{ ($loop->index % 5) * 80 }}">
                        <span class="step-num"><x-icon :name="$step->icon" /></span>
                        <span class="text-sm font-bold text-brand-300" dir="ltr">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3 class="mt-1 text-lg font-bold !text-white">{{ $step->tr('title') }}</h3>
                        <p class="mt-2 text-[0.9375rem]">{{ $step->tr('description') }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
