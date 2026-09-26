<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\ProcessStep;
use App\Models\Section;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Support\Seo;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $about = Section::get('about');

        return view('site.about', [
            'seo' => Seo::make($about?->tr('eyebrow') ?: __('site.nav.about'), $about?->tr('body'))
                ->using('about')
                ->breadcrumbs([[__('site.nav.home'), lroute('home')], [__('site.nav.about'), lroute('about')]])
                ->schema(self::pageType('AboutPage', __('site.nav.about'))),
            'statistics' => Statistic::published()->ordered()->get(),
            'steps' => ProcessStep::published()->ordered()->get(),
            'testimonials' => Testimonial::published()->ordered()->with(['avatar', 'logo'])->get(),
        ]);
    }

    public function contact(): View
    {
        return view('site.contact', [
            'seo' => Seo::make(__('site.nav.contact'), Section::get('contact')?->tr('subtitle'))
                ->using('contact')
                ->breadcrumbs([[__('site.nav.home'), lroute('home')], [__('site.nav.contact'), lroute('contact')]])
                ->schema(self::pageType('ContactPage', __('site.nav.contact'))),
        ]);
    }

    /** @return array<string, mixed> */
    protected static function pageType(string $type, string $name): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => $type,
            'name' => $name,
            'url' => url()->current(),
            'inLanguage' => app()->getLocale(),
            'isPartOf' => ['@id' => Seo::siteUrl().'#website'],
            'about' => ['@id' => Seo::siteUrl().'#organization'],
        ];
    }

    public function show(string $page): View
    {
        $page = Page::published()->where('slug', $page)->with('seo.ogImage')->firstOrFail();

        return view('site.page', [
            'page' => $page,
            'seo' => Seo::make($page->tr('title'), str($page->tr('body'))->stripTags()->squish()->limit(155))
                ->using($page)
                ->breadcrumbs([[__('site.nav.home'), lroute('home')], [$page->tr('title'), lroute('page', $page)]]),
        ]);
    }
}
