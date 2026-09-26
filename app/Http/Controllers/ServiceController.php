<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Section;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $intro = Section::get('services_intro');

        $services = Service::published()->ordered()->get();

        return view('site.services.index', [
            'services' => $services,
            'steps' => ProcessStep::published()->ordered()->get(),
            'seo' => Seo::make($intro?->tr('title') ?: __('site.nav.services'), $intro?->tr('subtitle'))
                ->using('services')
                ->breadcrumbs([[__('site.nav.home'), lroute('home')], [__('site.nav.services'), lroute('services.index')]])
                ->itemList('CollectionPage', __('site.nav.services'), $services->map(fn ($s) => [$s->tr('title'), lroute('services.show', $s)])),
        ]);
    }

    public function show(string $service): View
    {
        $service = Service::published()->where('slug', $service)->with(['image', 'seo.ogImage'])->firstOrFail();

        $seo = Seo::make($service->tr('title'), trim($service->tr('short').' '.$service->tr('description')), $service->image)
            ->using($service)
            ->breadcrumbs([
                [__('site.nav.home'), lroute('home')],
                [__('site.nav.services'), lroute('services.index')],
                [$service->tr('title'), lroute('services.show', $service)],
            ])
            ->schema([
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $service->tr('title'),
                'description' => $service->tr('short'),
                'serviceType' => $service->tr('title'),
                'url' => lroute('services.show', $service),
                'provider' => ['@id' => Seo::siteUrl().'#organization'],
                'areaServed' => ['@type' => 'Country', 'name' => 'Saudi Arabia'],
            ])
            ->schema(Faq::schema($faqs = $service->faqs()->published()->ordered()->get()));

        return view('site.services.show', [
            'service' => $service,
            'others' => Service::published()->ordered()->whereKeyNot($service->id)->limit(4)->get(),
            'faqs' => $faqs,
            // Internal links: projects built with this service first, then the latest ones.
            'projects' => PortfolioProject::visible()->with(['category', 'image'])
                ->orderByRaw('service_id = ? desc', [$service->id])->ordered()->limit(3)->get(),
            'posts' => Post::visible()->latestFirst()->with(['category', 'image'])->limit(3)->get(),
            'seo' => $seo,
        ]);
    }
}
