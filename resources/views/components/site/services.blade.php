{{-- Services grid. Intro text: Dashboard → Section texts → services_intro; cards: Dashboard → Services. --}}
@props(['services', 'withHead' => true, 'surface' => true])

@if ($services->isNotEmpty())
    <section id="services" @class(['section', 'bg-surface' => $surface]) aria-labelledby="services-title">
        <div class="container-x">
            @if ($withHead)
                <x-site.section-head :section="\App\Models\Section::get('services_intro')" id="services-title" :fallback="__('site.nav.services')" />
            @else
                <h2 id="services-title" class="sr-only">{{ __('site.nav.services') }}</h2>
            @endif

            <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                @foreach ($services as $service)
                    <li data-reveal data-delay="{{ ($loop->index % 4) * 60 }}">
                        <x-site.service-card :service="$service" />
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
