<?php

namespace Tests\Feature;

use App\Livewire\Admin\Faqs;
use App\Livewire\Admin\SeoManager;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @return array<int, array<string, mixed>> */
    protected function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);

        return collect($m[1])->flatMap(function ($json) {
            $data = json_decode($json, true, flags: JSON_THROW_ON_ERROR);

            return $data['@graph'] ?? [$data];
        })->all();
    }

    protected function types(string $url): array
    {
        return collect($this->jsonLd($this->get($url)->assertOk()->getContent()))
            ->map(fn ($n) => is_array($n['@type']) ? implode('+', $n['@type']) : $n['@type'])->all();
    }

    public function test_every_page_describes_the_business_and_website(): void
    {
        foreach (['/', '/about', '/services/web-design', '/blog', '/en/contact'] as $url) {
            $types = $this->types($url);
            $this->assertContains('Organization+ProfessionalService', $types, $url);
            $this->assertContains('WebSite', $types, $url);
        }

        $org = collect($this->jsonLd($this->get('/')->getContent()))->firstWhere('@id', url('/').'/#organization');
        $this->assertSame('customer service', $org['contactPoint'][0]['contactType']);
        $this->assertContains('https://www.instagram.com/nuqtahweb', $org['sameAs']);
    }

    public function test_page_specific_schema(): void
    {
        $this->assertContains('FAQPage', $this->types('/'));
        $this->assertContains('AboutPage', $this->types('/about'));
        $this->assertContains('ContactPage', $this->types('/contact'));
        $this->assertContains('CollectionPage', $this->types('/services'));
        $this->assertContains('CollectionPage', $this->types('/portfolio'));
        $this->assertContains('Blog', $this->types('/blog'));
        $this->assertContains('FAQPage', $this->types('/services/ecommerce'));

        $posting = collect($this->jsonLd($this->get('/blog/website-speed-and-sales')->getContent()))->firstWhere('@type', 'BlogPosting');
        $this->assertSame('ImageObject', $posting['image']['@type']);
        $this->assertGreaterThan(50, $posting['wordCount']);
        $this->assertNotEmpty($posting['articleSection']);
    }

    public function test_faqs_are_rendered_as_crawlable_html(): void
    {
        $faq = Faq::where('show_on_home', true)->first();
        $this->get('/')->assertSee('<details', false)->assertSee($faq->question_ar)->assertSee($faq->answer_ar);

        Faq::query()->update(['is_published' => false]);
        $this->get('/')->assertDontSee('"FAQPage"', false);
    }

    public function test_social_and_article_meta_tags(): void
    {
        $this->get('/blog/website-speed-and-sales')
            ->assertSee('property="og:type" content="article"', false)
            ->assertSee('property="article:published_time"', false)
            ->assertSee('property="og:image:width"', false)
            ->assertSee('property="og:image:alt"', false)
            ->assertSee('property="og:locale:alternate" content="en_US"', false);
    }

    public function test_descriptions_are_clean_and_within_google_limits(): void
    {
        Service::where('slug', 'web-design')->update(['short_ar' => null, 'description_ar' => "## عنوان\n\n**نص عريض** ".str_repeat('كلمة ', 80)]);

        $html = $this->get('/services/web-design')->getContent();
        preg_match('/<meta name="description" content="([^"]*)"/', $html, $m);
        $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($m[1])));
        $this->assertStringNotContainsString('##', $m[1]);
        $this->assertStringNotContainsString('**', $m[1]);
    }

    public function test_sitemap_has_images_alternates_and_dates(): void
    {
        $this->get('/sitemap.xml')
            ->assertSee('xmlns:image=', false)
            ->assertSee('<image:loc>', false)
            ->assertSee('hreflang="x-default"', false)
            ->assertSee('<loc>'.url('/blog').'</loc>', false)
            ->assertSee('<lastmod>', false);
    }

    public function test_blog_feed(): void
    {
        $post = Post::visible()->first();
        $this->get('/blog/feed')->assertOk()->assertHeader('Content-Type', 'application/rss+xml; charset=UTF-8')->assertSee('<rss version="2.0"', false)->assertSee($post->title_ar);
        $this->get('/en/blog/feed')->assertOk()->assertSee('<language>en-US</language>', false);
        $this->get('/')->assertSee('type="application/rss+xml"', false);
    }

    public function test_verification_meta_tags(): void
    {
        SiteSetting::putMany(['google_site_verification' => 'abc123XYZ', 'bing_site_verification' => 'B1NG'], 'analytics');

        $this->get('/')->assertSee('<meta name="google-site-verification" content="abc123XYZ">', false)->assertSee('<meta name="msvalidate.01" content="B1NG">', false);
    }

    public function test_out_of_range_blog_pages_are_404(): void
    {
        $this->get('/blog?page=2')->assertNotFound();
        $this->get('/blog?page=1')->assertOk();
    }

    public function test_production_redirects_to_the_canonical_host(): void
    {
        config(['app.url' => 'https://nuqtahweb.com']);
        $this->app['env'] = 'production';

        $this->get('http://www.nuqtahweb.com/services?x=1')->assertRedirect('https://nuqtahweb.com/services?x=1')->assertStatus(301);
        $this->get('https://nuqtahweb.com/services')->assertOk();
    }

    public function test_dashboard_is_never_indexed(): void
    {
        $this->get('/admin/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->actingAs($this->admin())->get('/admin')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_service_pages_link_to_related_work_and_articles(): void
    {
        $this->get('/services/ecommerce')
            ->assertSee('/portfolio/glow-beauty-store', false)
            ->assertSee('/blog/', false);
        $this->get('/blog/website-speed-and-sales')->assertSee('/services/web-design', false);
    }

    public function test_images_fall_back_to_meaningful_alt_text(): void
    {
        $post = Post::where('slug', 'website-speed-and-sales')->with('image')->first();
        $post->image->update(['alt_ar' => null]);

        $this->get('/blog/website-speed-and-sales')->assertSee('alt="'.e($post->title_ar).'"', false);
    }

    public function test_faqs_are_managed_in_the_dashboard(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(Faqs::class)
            ->call('create')
            ->set('form.question_ar', 'هل تقدمون خدمة الدعم الفني؟')
            ->set('form.answer_ar', 'نعم على مدار الأسبوع.')
            ->set('form.service_id', Service::where('slug', 'hosting')->value('id'))
            ->set('form.show_on_home', false)
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/services/hosting')->assertSee('هل تقدمون خدمة الدعم الفني؟');
        $this->get('/')->assertDontSee('هل تقدمون خدمة الدعم الفني؟');
    }

    public function test_seo_health_report_flags_problems(): void
    {
        $this->actingAs($this->admin());
        Service::where('slug', 'hosting')->update(['title_en' => null]);

        Livewire::test(SeoManager::class)->assertSee('صحة السيو')->assertSee('بدون ترجمة إنجليزية');
    }
}
