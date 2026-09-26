<?php

namespace Tests\Feature;

use App\Models\PortfolioProject;
use App\Models\Section;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(); // after Storage::fake('uploads') in the base TestCase, inside the test transaction
    }

    public function test_all_public_pages_render_in_both_languages(): void
    {
        foreach (['', '/about', '/services', '/services/web-design', '/portfolio', '/portfolio/jabi-platform', '/blog', '/blog/category/guides', '/blog/website-speed-and-sales', '/contact', '/privacy', '/terms'] as $path) {
            $this->get($path ?: '/')->assertOk();
            $this->get('/en'.$path)->assertOk();
        }
    }

    public function test_arabic_is_rtl_and_english_is_ltr(): void
    {
        $this->get('/')->assertSee('<html lang="ar" dir="rtl">', false);
        $this->get('/en')->assertSee('<html lang="en" dir="ltr">', false);
    }

    public function test_homepage_content_comes_from_the_database(): void
    {
        Section::where('key', 'hero')->update(['title_ar' => 'عنوان تجريبي من لوحة التحكم', 'highlight_ar' => null]);

        $this->get('/')
            ->assertSee('عنوان تجريبي من لوحة التحكم')
            ->assertSee('تصميم المواقع')          // service
            ->assertSee('نظام جابي')              // portfolio project
            ->assertSee('محمد الغامدي')           // testimonial
            ->assertSee('data-counter="37"', false) // statistic
            ->assertSee('966540539883');          // WhatsApp from settings
    }

    public function test_english_falls_back_to_arabic_when_translation_is_empty(): void
    {
        Service::where('slug', 'web-design')->update(['title_en' => null]);

        $this->get('/en/services/web-design')->assertOk()->assertSee('تصميم المواقع');
    }

    public function test_unpublished_and_scheduled_content_is_hidden(): void
    {
        Service::where('slug', 'hosting')->update(['is_published' => false]);
        PortfolioProject::where('slug', 'uphone-store')->update(['published_at' => now()->addWeek()]);

        $this->get('/services/hosting')->assertNotFound();
        $this->get('/portfolio/uphone-store')->assertNotFound();
        $this->get('/services')->assertDontSee('/services/hosting', false);
        $this->get('/sitemap.xml')->assertDontSee('/services/hosting', false)->assertDontSee('uphone-store', false);
    }

    public function test_seo_tags_are_rendered_server_side(): void
    {
        $this->get('/services/web-design')
            ->assertSee('<link rel="canonical"', false)
            ->assertSee('hreflang="en"', false)
            ->assertSee('property="og:title"', false)
            ->assertSee('"@type":"BreadcrumbList"', false)
            ->assertSee('"@type":"Service"', false);

        $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->assertSee('/en/portfolio/jabi-platform', false);
        $this->get('/robots.txt')->assertOk()->assertSee('User-agent: *');
    }

    public function test_blog_is_part_of_the_site(): void
    {
        $this->get('/blog')->assertOk()->assertSee('كيف تختار شركة تصميم مواقع مناسبة لمشروعك؟');
        $this->get('/')->assertSee('href="'.url('/blog').'"', false)->assertSee('لماذا تؤثر سرعة موقعك مباشرة على مبيعاتك؟');
    }

    public function test_language_switcher_points_to_the_same_page(): void
    {
        $this->get('/services/web-design')->assertSee('href="'.url('/en/services/web-design').'"', false);
        $this->get('/en/portfolio')->assertSee('href="'.url('/portfolio').'"', false);
    }
}
