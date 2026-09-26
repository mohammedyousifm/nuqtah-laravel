{{--
    FAQ accordion. Uses native <details> so every answer is in the HTML (crawlable, works without JS).
    The matching FAQPage schema is added by the controller (App\Models\Faq::schema).
--}}
@props(['faqs', 'title' => null, 'surface' => false])

@if ($faqs->isNotEmpty())
    @php $intro = \App\Models\Section::get('faq_intro'); @endphp
    <section id="faq" @class(['section', 'bg-surface' => $surface]) aria-labelledby="faq-title">
        <div class="container-x">
            @if ($title)
                <h2 id="faq-title" class="section-title mb-10 text-center md:mb-12">{{ $title }}</h2>
            @else
                <x-site.section-head :section="$intro" id="faq-title" :fallback="__('site.faq.title')" />
            @endif

            <div class="mx-auto max-w-3xl space-y-3">
                @foreach ($faqs as $faq)
                    <details class="group card overflow-hidden open:border-brand-200 open:shadow-lift" @if ($loop->first) open @endif data-reveal data-delay="{{ min($loop->index, 5) * 50 }}">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-start font-bold text-ink md:px-6 md:py-5 [&::-webkit-details-marker]:hidden">
                            <span>{{ $faq->tr('question') }}</span>
                            <span class="grid size-8 shrink-0 place-items-center rounded-full bg-brand-50 text-brand-700 transition-transform duration-300 group-open:rotate-45">
                                <x-icon name="plus" class="size-4" />
                            </span>
                        </summary>
                        <div class="prose-nw border-t border-line px-5 py-4 text-[0.9375rem] md:px-6">
                            {!! rich_text($faq->tr('answer')) !!}
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
