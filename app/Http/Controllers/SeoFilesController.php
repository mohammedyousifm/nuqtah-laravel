<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Section;
use App\Models\SeoMetadata;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;

class SeoFilesController extends Controller
{
    public function sitemap(): Response
    {
        $noindex = SeoMetadata::where('noindex', true)->get();
        $hidden = fn (string $type) => $noindex->where('seoable_type', $type)->pluck('seoable_id')->all();
        $hiddenRoutes = $noindex->whereNotNull('route_key')->pluck('route_key')->all();

        $services = Service::published()->ordered()->whereNotIn('id', $hidden((new Service)->getMorphClass()))->with('image')->get();
        $projects = PortfolioProject::visible()->ordered()->whereNotIn('id', $hidden((new PortfolioProject)->getMorphClass()))->with(['image', 'gallery'])->get();
        $posts = Post::visible()->latestFirst()->whereNotIn('id', $hidden((new Post)->getMorphClass()))->with('image')->get();
        $pages = Page::published()->whereNotIn('id', $hidden((new Page)->getMorphClass()))->get();

        $latest = fn (Collection $items) => $items->max('updated_at');
        $hero = Section::get('hero');

        // Listing pages get the date of their most recently changed item, so crawlers know when to revisit.
        $static = [
            'home' => [collect([$latest($services), $latest($projects), $latest($posts), $hero?->updated_at])->filter()->max(), array_filter([$hero?->image])],
            'about' => [Section::get('about')?->updated_at, array_filter([Section::get('about')?->image])],
            'services.index' => [$latest($services), []],
            'portfolio.index' => [$latest($projects), []],
            'blog.index' => [$posts->first()?->published_at, []],
            'contact' => [null, []],
        ];

        $entries = collect();
        foreach ($static as $name => [$updated, $images]) {
            if (! in_array(explode('.', $name)[0], $hiddenRoutes, true)) {
                $entries->push(['route' => $name, 'params' => [], 'updated' => $updated, 'images' => $images]);
            }
        }

        foreach ($services as $s) {
            $entries->push(['route' => 'services.show', 'params' => $s, 'updated' => $s->updated_at, 'images' => array_filter([$s->image])]);
        }
        foreach ($projects as $p) {
            $entries->push(['route' => 'portfolio.show', 'params' => $p, 'updated' => $p->updated_at, 'images' => array_filter([$p->image, ...$p->gallery])]);
        }
        foreach ($posts as $p) {
            $entries->push(['route' => 'blog.show', 'params' => $p, 'updated' => $p->updated_at, 'images' => array_filter([$p->image])]);
        }
        foreach ($pages as $p) {
            $entries->push(['route' => 'page', 'params' => $p, 'updated' => $p->updated_at, 'images' => []]);
        }

        return response()
            ->view('seo.sitemap', ['entries' => $entries], 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /livewire',
            'Disallow: /*?*type=',
            'Allow: /build/',
            'Allow: /uploads/',
            '',
            'Sitemap: '.route('sitemap'),
        ];
        if (! app()->isProduction()) {
            // Keep staging/local copies out of search engines.
            $lines = ['User-agent: *', 'Disallow: /'];
        }

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /** Absolute URL of an image for the sitemap (largest stored size). */
    public static function imageUrl(Media $media): string
    {
        return url($media->url());
    }
}
