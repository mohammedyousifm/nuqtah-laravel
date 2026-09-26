@php
    use App\Models\Page;
    use App\Models\Service;
    use App\Models\SocialLink;
    use App\Support\Navigation;

    $socials = SocialLink::active()->ordered()->get();
    $footerServices = Service::published()->ordered()->limit(6)->get(['id', 'slug', 'title_ar', 'title_en']);
    $legalPages = Page::published()->where('show_in_footer', true)->ordered()->get(['id', 'slug', 'title_ar', 'title_en']);
    $siteName = settings()->tr('site_name');
    $copyright = settings()->tr('copyright') ?: __('site.footer.rights', ['year' => now()->year, 'name' => $siteName]);
@endphp

<footer class="relative overflow-hidden bg-navy-950 text-white/65">
    <div class="bg-grid absolute inset-0 opacity-40 [mask-image:linear-gradient(black,transparent)]" aria-hidden="true"></div>
    <div class="container-x relative grid grid-cols-2 gap-x-6 gap-y-10 py-14 md:py-16 lg:grid-cols-[1.4fr_1fr_1fr_1.3fr] lg:gap-8">
        <div class="col-span-2 lg:col-span-1">
            <a href="{{ lroute('home') }}" class="inline-flex items-center gap-2.5" aria-label="{{ __('site.a11y.home', ['name' => $siteName]) }}">
                <x-site.logo dark size="lg" />
            </a>
            @if ($about = settings()->tr('footer_about'))
                <p class="mt-5 max-w-xs text-[0.9375rem] leading-7">{{ $about }}</p>
            @endif
            @if ($socials->isNotEmpty())
                <ul class="mt-6 flex flex-wrap gap-2" aria-label="{{ __('site.a11y.social') }}">
                    @foreach ($socials as $social)
                        <li>
                            <a href="{{ $social->url }}" target="_blank" rel="noopener"
                               @class(['grid size-11 place-items-center rounded-xl bg-white/5 text-white ring-1 ring-white/10 transition-colors',
                                       'hover:bg-whatsapp hover:ring-whatsapp' => $social->platform === 'whatsapp',
                                       'hover:bg-brand-600 hover:ring-brand-600' => $social->platform !== 'whatsapp'])
                               aria-label="{{ $social->name() }}">
                                <x-icon :name="$social->icon()" class="size-5" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <nav aria-labelledby="footer-links">
            <h2 id="footer-links" class="text-base font-bold !text-white">{{ __('site.footer.links') }}</h2>
            <ul class="mt-4 space-y-1 text-[0.9375rem]">
                @foreach (Navigation::main() as $item)
                    <li><a class="inline-block py-1.5 transition-colors hover:text-white" href="{{ $item['url'] }}" @if ($item['external']) target="_blank" rel="noopener" @endif>{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-labelledby="footer-services">
            <h2 id="footer-services" class="text-base font-bold !text-white">{{ __('site.footer.services') }}</h2>
            <ul class="mt-4 space-y-1 text-[0.9375rem]">
                @foreach ($footerServices as $service)
                    <li><a class="inline-block py-1.5 transition-colors hover:text-white" href="{{ lroute('services.show', $service) }}">{{ $service->tr('title') }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="col-span-2 lg:col-span-1">
            <h2 class="text-base font-bold !text-white">{{ __('site.footer.contact') }}</h2>
            <ul class="mt-4 space-y-3 text-[0.9375rem]">
                @if ($phone = settings()->get('phone'))
                    <li><a href="{{ settings()->phoneHref() }}" class="flex items-center gap-3 transition-colors hover:text-white"><x-icon name="phone" class="size-5 text-brand-400" /><span dir="ltr">{{ $phone }}</span></a></li>
                @endif
                @if ($email = settings()->get('email'))
                    <li><a href="mailto:{{ $email }}" class="flex items-center gap-3 transition-colors hover:text-white"><x-icon name="mail" class="size-5 text-brand-400" /><span class="break-all" dir="ltr">{{ $email }}</span></a></li>
                @endif
                @if ($address = settings()->tr('address'))
                    <li class="flex items-center gap-3"><x-icon name="map-pin" class="size-5 text-brand-400" /><span>{{ $address }}</span></li>
                @endif
                @if ($hours = settings()->tr('response_time'))
                    <li class="flex items-center gap-3"><x-icon name="clock" class="size-5 text-brand-400" /><span>{{ $hours }}</span></li>
                @endif
            </ul>
            @if (settings()->whatsappNumber())
                <a href="{{ settings()->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-whatsapp mt-6 w-full xs:w-auto">
                    <x-icon name="whatsapp" />
                    <span>{{ __('site.cta.chat_whatsapp') }}</span>
                </a>
            @endif
        </div>
    </div>

    <div class="relative border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-3 py-6 pb-24 text-center text-sm sm:flex-row sm:pb-6 sm:text-start">
            <p>{{ $copyright }}</p>
            @if ($legalPages->isNotEmpty())
                <ul class="flex flex-wrap items-center justify-center gap-x-5">
                    @foreach ($legalPages as $page)
                        <li><a href="{{ lroute('page', $page) }}" class="inline-block py-2 transition-colors hover:text-white">{{ $page->tr('title') }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</footer>
