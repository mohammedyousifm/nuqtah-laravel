{{-- Contact methods (from Site Settings + Social Links) and the Livewire contact form. --}}
@props(['headingLevel' => 'h2'])

@php
    use App\Models\SocialLink;

    $intro = \App\Models\Section::get('contact');
    $socials = SocialLink::active()->ordered()->where('platform', '!=', 'whatsapp')->get();
    $phone = settings()->get('phone');
    $email = settings()->get('email');
    // Tiles are two per row; the last one spans the full row when the count is odd.
    $tiles = collect();
    if ($phone) $tiles->push(['href' => settings()->phoneHref(), 'icon' => 'phone', 'title' => __('site.contact.phone'), 'value' => $phone, 'external' => false]);
    foreach ($socials as $s) $tiles->push(['href' => $s->url, 'icon' => $s->icon(), 'title' => $s->name(), 'value' => $s->label ?: $s->name(), 'external' => true]);
    if ($email) $tiles->splice(min(2, $tiles->count()), 0, [['href' => 'mailto:'.$email, 'icon' => 'mail', 'title' => __('site.contact.email'), 'value' => $email, 'external' => false, 'wide' => true]]);
@endphp

<section id="contact" class="section bg-surface" aria-labelledby="contact-title">
    <div class="container-x">
        <div class="section-head" data-reveal>
            <p class="eyebrow">{{ $intro?->tr('eyebrow') ?: __('site.nav.contact') }}</p>
            <{{ $headingLevel }} id="contact-title" class="section-title">{!! $intro ? $intro->titleHtml('text-brand-600') : e(__('site.nav.contact')) !!}</{{ $headingLevel }}>
            @if ($subtitle = $intro?->tr('subtitle'))
                <p class="section-lead">{{ $subtitle }}</p>
            @endif
        </div>

        <div class="grid gap-8 lg:grid-cols-[1fr_1.15fr] lg:gap-10">
            <ul class="grid content-start gap-3 xs:grid-cols-2" data-reveal>
                @if (settings()->whatsappNumber())
                    <li class="xs:col-span-2">
                        <a href="{{ settings()->whatsappUrl() }}" target="_blank" rel="noopener" class="group flex items-center gap-4 rounded-[var(--radius-card)] bg-whatsapp p-5 text-white shadow-[0_18px_40px_-20px_rgb(31_168_85/0.8)] transition-transform hover:-translate-y-0.5">
                            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-white/15"><x-icon name="whatsapp" class="size-6" /></span>
                            <span class="min-w-0 grow">
                                <span class="block text-lg font-bold">{{ __('site.contact.wa_title') }}</span>
                                <span class="block text-sm text-white/85">{{ __('site.contact.wa_desc') }}</span>
                            </span>
                            <span class="hidden text-sm font-semibold xs:block" dir="ltr">{{ settings()->get('whatsapp') ?: $phone }}</span>
                        </a>
                    </li>
                @endif
                @foreach ($tiles as $tile)
                    @php $wide = ($tile['wide'] ?? false) || ($loop->last && $tiles->where('wide', '!=', true)->count() % 2 === 1); @endphp
                    <li @class(['xs:col-span-2' => $wide])>
                        <a href="{{ $tile['href'] }}" @if ($tile['external']) target="_blank" rel="noopener" @endif class="card card-hover flex h-full items-center gap-4 p-5">
                            <span class="icon-tile"><x-icon :name="$tile['icon']" /></span>
                            <span class="min-w-0">
                                <span class="block font-bold text-ink">{{ $tile['title'] }}</span>
                                <span class="block text-sm break-words" dir="ltr">{{ $tile['value'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="card p-6 md:p-8" data-reveal data-delay="100">
                <livewire:site.contact-form />
            </div>
        </div>
    </div>
</section>
