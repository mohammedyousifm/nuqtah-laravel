<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Section;
use App\Support\Seo;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $intro = Section::get('portfolio_intro');

        return view('site.portfolio.index', [
            'seo' => Seo::make($intro?->tr('title') ?: __('site.nav.work'), $intro?->tr('subtitle'))
                ->using('portfolio')
                ->breadcrumbs([[__('site.nav.home'), lroute('home')], [__('site.nav.work'), lroute('portfolio.index')]])
                ->itemList('CollectionPage', __('site.nav.work'), PortfolioProject::visible()->ordered()->get(['id', 'slug', 'name_ar', 'name_en'])
                    ->map(fn ($p) => [$p->tr('name'), lroute('portfolio.show', $p)])),
        ]);
    }

    public function show(string $project): View
    {
        $project = PortfolioProject::visible()
            ->where('slug', $project)
            ->with(['category', 'image', 'gallery', 'seo.ogImage'])
            ->firstOrFail();

        $seo = Seo::make($project->tr('name'), trim($project->tr('short').' '.$project->tr('description')), $project->image)
            ->using($project)
            ->article($project->published_at ?? $project->created_at, $project->updated_at, $project->category?->tr('name'))
            ->breadcrumbs([
                [__('site.nav.home'), lroute('home')],
                [__('site.nav.work'), lroute('portfolio.index')],
                [$project->tr('name'), lroute('portfolio.show', $project)],
            ])
            ->schema(array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'CreativeWork',
                'name' => $project->tr('name'),
                'description' => $project->tr('short'),
                'image' => $project->image ? url($project->image->url()) : null,
                'url' => $project->project_url,
                'creator' => ['@id' => Seo::siteUrl().'#organization'],
                'dateCreated' => ($project->published_at ?? $project->created_at)->toIso8601String(),
                'keywords' => $project->technologies ? implode(', ', $project->technologies) : null,
            ]));

        return view('site.portfolio.show', [
            'project' => $project,
            'related' => PortfolioProject::visible()->ordered()
                ->whereKeyNot($project->id)
                ->when($project->portfolio_category_id, fn ($q) => $q->orderByRaw('portfolio_category_id = ? desc', [$project->portfolio_category_id]))
                ->with(['category', 'image'])
                ->limit(3)
                ->get(),
            'seo' => $seo,
        ]);
    }
}
