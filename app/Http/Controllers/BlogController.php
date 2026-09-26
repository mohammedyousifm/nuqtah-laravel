<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\Section;
use App\Support\Seo;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(?string $category = null): View
    {
        $current = $category ? BlogCategory::where('slug', $category)->firstOrFail() : null;
        $intro = Section::get('blog_intro');

        $posts = Post::visible()
            ->latestFirst()
            ->with(['category', 'image'])
            ->when($current, fn ($q) => $q->where('blog_category_id', $current->id))
            ->paginate(9)
            ->withQueryString();

        // Pages past the end are real 404s, not empty "soft 404" pages.
        abort_if($posts->currentPage() > max(1, $posts->lastPage()), 404);

        $title = $current ? $current->tr('name') : ($intro?->tr('title') ?: __('site.nav.blog'));
        $crumbs = [[__('site.nav.home'), lroute('home')], [__('site.nav.blog'), lroute('blog.index')]];
        if ($current) {
            $crumbs[] = [$current->tr('name'), lroute('blog.category', $current)];
        }

        $seo = Seo::make($current ? $title.' — '.__('site.nav.blog') : $title, $intro?->tr('subtitle'))
            ->using($current ? null : 'blog')
            ->breadcrumbs($crumbs);
        if ($posts->currentPage() > 1) {
            $seo->canonical = $posts->url($posts->currentPage());
        }
        $seo->schema([
            '@context' => 'https://schema.org',
            '@type' => 'Blog',
            'name' => $title,
            'url' => url()->current(),
            'inLanguage' => app()->getLocale(),
            'publisher' => ['@id' => Seo::siteUrl().'#organization'],
            'blogPost' => $posts->getCollection()->map(fn ($p) => [
                '@type' => 'BlogPosting',
                'headline' => $p->tr('title'),
                'url' => lroute('blog.show', $p),
                'datePublished' => $p->published_at->toIso8601String(),
            ])->values()->all(),
        ]);

        return view('site.blog.index', [
            'posts' => $posts,
            'categories' => BlogCategory::ordered()->whereHas('posts', fn ($q) => $q->visible())->get(),
            'current' => $current,
            'intro' => $intro,
            'title' => $title,
            'crumbs' => $crumbs,
            'seo' => $seo,
        ]);
    }

    public function category(string $category): View
    {
        return $this->index($category);
    }

    /** RSS 2.0 feed of the latest articles (per language). */
    public function feed(): Response
    {
        $posts = Post::visible()->latestFirst()->with(['category', 'author'])->limit(20)->get();

        return response()
            ->view('seo.feed', ['posts' => $posts], 200)
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    public function show(string $post): View
    {
        $post = Post::visible()->where('slug', $post)->with(['category', 'image', 'author', 'seo.ogImage'])->firstOrFail();

        $seo = Seo::make($post->tr('title'), trim($post->tr('excerpt').' '.$post->tr('body')), $post->image)
            ->using($post)
            ->article($post->published_at, $post->updated_at, $post->category?->tr('name'))
            ->breadcrumbs([
                [__('site.nav.home'), lroute('home')],
                [__('site.nav.blog'), lroute('blog.index')],
                [$post->tr('title'), lroute('blog.show', $post)],
            ])
            ->schema(array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'BlogPosting',
                'headline' => $post->tr('title'),
                'description' => $post->summary(155),
                'image' => $post->image ? [
                    '@type' => 'ImageObject',
                    'url' => url($post->image->urlFor(1200)),
                    'width' => min(1200, (int) $post->image->width),
                    'height' => $post->image->width ? (int) round($post->image->height * min(1200, $post->image->width) / $post->image->width) : null,
                ] : null,
                'articleSection' => $post->category?->tr('name'),
                'wordCount' => $post->wordCount(),
                'datePublished' => $post->published_at->toIso8601String(),
                'dateModified' => $post->updated_at->toIso8601String(),
                'inLanguage' => app()->getLocale(),
                'mainEntityOfPage' => lroute('blog.show', $post),
                'author' => ['@type' => $post->author ? 'Person' : 'Organization', 'name' => $post->author?->name ?? settings()->tr('site_name')],
                'publisher' => ['@id' => Seo::siteUrl().'#organization'],
            ]));

        return view('site.blog.show', [
            'post' => $post,
            'related' => Post::visible()->latestFirst()->whereKeyNot($post->id)
                ->when($post->blog_category_id, fn ($q) => $q->orderByRaw('blog_category_id = ? desc', [$post->blog_category_id]))
                ->with(['category', 'image'])->limit(3)->get(),
            'seo' => $seo,
        ]);
    }
}
