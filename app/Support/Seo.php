<?php

namespace App\Support;

use App\Models\Media;
use App\Models\SeoMetadata;
use App\Models\SocialLink;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/**
 * Resolves the SEO values for a page: dashboard overrides first, then the page's own
 * content (title/description), then the global defaults from Site Settings.
 */
class Seo
{
    /** Google shows roughly this many characters of a title / description. */
    public const TITLE_MAX = 60;

    public const DESCRIPTION_MAX = 155;

    public ?string $title = null;

    public ?string $description = null;

    public ?Media $image = null;

    public ?string $canonical = null;

    public bool $noindex = false;

    public string $type = 'website';

    /** @var array<int, array<string, mixed>> */
    public array $schema = [];

    public ?string $ogTitle = null;

    public ?string $ogDescription = null;

    /** Open Graph article data: published, modified, section. */
    public array $article = [];

    public static function make(?string $title = null, ?string $description = null, ?Media $image = null): self
    {
        $seo = new self;
        $seo->title = $title;
        $seo->description = $description;
        $seo->image = $image;

        return $seo;
    }

    /** Apply the dashboard record for a fixed page (home, about…) or a model (service, project, page). */
    public function using(string|Model|null $source): self
    {
        $meta = match (true) {
            is_string($source) => once(fn () => SeoMetadata::with('ogImage')->where('route_key', $source)->first()),
            $source instanceof Model && method_exists($source, 'seo') => $source->seo,
            default => null,
        };

        if ($meta) {
            $this->title = $meta->tr('title') ?: $this->title;
            $this->description = $meta->tr('description') ?: $this->description;
            $this->ogTitle = $meta->tr('og_title');
            $this->ogDescription = $meta->tr('og_description');
            $this->image = $meta->ogImage ?: $this->image;
            $this->canonical = $meta->canonical_url ?: $this->canonical;
            $this->noindex = $meta->noindex;
            if ($meta->schema) {
                $this->schema[] = $meta->schema;
            }
        }

        return $this;
    }

    public function type(string $type): self
    {
        $this->type = $type;

        return $this;
    }

    public function article(CarbonInterface $published, ?CarbonInterface $modified = null, ?string $section = null): self
    {
        $this->type = 'article';
        $this->article = array_filter([
            'published_time' => $published->toIso8601String(),
            'modified_time' => $modified?->toIso8601String(),
            'section' => $section,
        ]);

        return $this;
    }

    /** @param  array<string, mixed>|null  $schema */
    public function schema(?array $schema): self
    {
        if ($schema) {
            $this->schema[] = $schema;
        }

        return $this;
    }

    /** @param  array<int, array{0: string, 1: string}>  $crumbs  [label, url] */
    public function breadcrumbs(array $crumbs): self
    {
        return $this->schema([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)->values()->map(fn ($c, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1],
            ])->all(),
        ]);
    }

    /**
     * ItemList of links (services, projects, articles) for listing pages.
     *
     * @param  iterable<array{0: string, 1: string}>  $items  [name, url]
     */
    public function itemList(string $type, string $name, iterable $items): self
    {
        return $this->schema([
            '@context' => 'https://schema.org',
            '@type' => $type,
            'name' => $name,
            'url' => url()->current(),
            'isPartOf' => ['@id' => self::siteUrl().'#website'],
            'mainEntity' => [
                '@type' => 'ItemList',
                'itemListElement' => collect($items)->values()->map(fn ($item, $i) => [
                    '@type' => 'ListItem', 'position' => $i + 1, 'name' => $item[0], 'url' => $item[1],
                ])->all(),
            ],
        ]);
    }

    // ---- Resolved values used by <x-seo> ---------------------------------------------------

    public function fullTitle(): string
    {
        $settings = app(Settings::class);
        $site = (string) $settings->tr('site_name');

        if (! $this->title) {
            return $settings->tr('seo_title') ?: $site;
        }
        if (str_contains($this->title, $site)) {
            return $this->title;
        }

        // Drop the brand suffix when it would push the title past what Google displays.
        $withBrand = "{$this->title} | {$site}";

        return mb_strlen($withBrand) <= self::TITLE_MAX + 5 ? $withBrand : $this->title;
    }

    public function resolvedDescription(): string
    {
        return self::cleanText($this->description ?: app(Settings::class)->tr('seo_description'), self::DESCRIPTION_MAX);
    }

    /** Plain text from Markdown/HTML, trimmed at a word boundary. */
    public static function cleanText(?string $text, int $limit): string
    {
        $text = strip_tags(rich_text((string) $text));
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = (string) str($text)->replaceMatches('/[#>*_`\[\]]+/u', '')->squish();

        return (string) str($text)->limit($limit, '…', preserveWords: true);
    }

    public function resolvedImage(): ?Media
    {
        return $this->image ?? app(Settings::class)->media('og_image_id');
    }

    public function imageUrl(): ?string
    {
        $image = $this->resolvedImage();

        return $image ? url($image->urlFor(1200)) : null;
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?: url()->current();
    }

    /** X (Twitter) handle from the social links, e.g. "@nuqtahweb". */
    public function twitterSite(): ?string
    {
        $label = once(fn () => SocialLink::active()->where('platform', 'x')->value('label'));

        return $label && str_starts_with($label, '@') ? $label : null;
    }

    public static function siteUrl(): string
    {
        return rtrim(lroute('home'), '/').'/';
    }

    /**
     * Sitewide knowledge graph: the business (with logo, contacts and profiles) and the website.
     *
     * @return array<string, mixed>
     */
    public static function siteGraph(): array
    {
        $settings = app(Settings::class);
        $home = self::siteUrl();
        $logo = $settings->media('logo_id');
        $phone = $settings->get('phone');

        $organization = array_filter([
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => $home.'#organization',
            'name' => $settings->tr('site_name'),
            'alternateName' => $settings->tr('site_name', app()->getLocale() === 'ar' ? 'en' : 'ar'),
            'url' => $home,
            'logo' => ['@type' => 'ImageObject', 'url' => $logo ? url($logo->url()) : asset('icon-512.png'), 'width' => 512, 'height' => 512],
            'image' => ($og = $settings->media('og_image_id')) ? url($og->url()) : null,
            'description' => $settings->tr('seo_description'),
            'email' => $settings->get('email'),
            'telephone' => $phone,
            'priceRange' => '$$',
            'address' => array_filter(['@type' => 'PostalAddress', 'addressCountry' => 'SA', 'streetAddress' => $settings->tr('address')]),
            'areaServed' => ['@type' => 'Country', 'name' => 'Saudi Arabia'],
            'contactPoint' => $phone ? [[
                '@type' => 'ContactPoint',
                'telephone' => $phone,
                'contactType' => 'customer service',
                'areaServed' => 'SA',
                'availableLanguage' => ['Arabic', 'English'],
            ]] : null,
            'sameAs' => once(fn () => SocialLink::active()->pluck('url')->all()) ?: null,
        ]);

        return [
            '@context' => 'https://schema.org',
            '@graph' => [
                $organization,
                [
                    '@type' => 'WebSite',
                    '@id' => $home.'#website',
                    'url' => $home,
                    'name' => $settings->tr('site_name'),
                    'inLanguage' => app()->getLocale(),
                    'publisher' => ['@id' => $home.'#organization'],
                ],
            ],
        ];
    }
}
