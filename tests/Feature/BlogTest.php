<?php

namespace Tests\Feature;

use App\Livewire\Admin\Blog\Categories;
use App\Livewire\Admin\Blog\Form;
use App\Livewire\Admin\Blog\Index;
use App\Models\BlogCategory;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BlogTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_posts_are_public(): void
    {
        $live = Post::factory()->create(['title_ar' => 'مقال منشور']);
        $draft = Post::factory()->draft()->create(['title_ar' => 'مسودة سرية']);
        $scheduled = Post::factory()->scheduled()->create(['title_ar' => 'مقال مجدول']);

        $this->get('/blog')->assertOk()->assertSee('مقال منشور')->assertDontSee('مسودة سرية')->assertDontSee('مقال مجدول');
        $this->get('/blog/'.$live->slug)->assertOk()->assertSee('"@type":"BlogPosting"', false)->assertSee('og:type" content="article"', false);
        $this->get('/blog/'.$draft->slug)->assertNotFound();
        $this->get('/blog/'.$scheduled->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertSee('/blog/'.$live->slug, false)->assertDontSee($draft->slug, false);
    }

    public function test_category_pages_filter_posts(): void
    {
        $guides = BlogCategory::create(['slug' => 'guides', 'name_ar' => 'أدلة']);
        Post::factory()->create(['title_ar' => 'دليل الاستضافة', 'blog_category_id' => $guides->id]);
        Post::factory()->create(['title_ar' => 'مقال آخر']);

        $this->get('/blog/category/guides')->assertOk()->assertSee('دليل الاستضافة')->assertDontSee('مقال آخر');
        $this->get('/en/blog/category/guides')->assertOk();
        $this->get('/blog/category/missing')->assertNotFound();
    }

    public function test_blog_list_is_paginated(): void
    {
        Post::factory()->count(11)->create();

        $this->get('/blog')->assertSee('rel="next"', false);
        $this->get('/blog?page=2')->assertOk()->assertSee('rel="prev"', false);
    }

    public function test_admins_write_and_schedule_posts(): void
    {
        $user = $this->admin();
        $this->actingAs($user);

        Livewire::test(Form::class)
            ->set('form.title_ar', 'مقال جديد من لوحة التحكم')
            ->set('form.title_en', 'New Dashboard Post')
            ->set('form.body_ar', "## عنوان\n\nنص **المقال**")
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $post = Post::where('slug', 'new-dashboard-post')->firstOrFail();
        $this->assertTrue($post->author->is($user));
        $this->get('/blog/new-dashboard-post')->assertOk()->assertSee('<strong>المقال</strong>', false)->assertSee($user->name);

        Livewire::test(Form::class, ['post' => $post])
            ->set('form.published_at', now()->addDays(3)->format('Y-m-d\TH:i'))
            ->call('save')
            ->assertHasNoErrors();
        $this->get('/blog/new-dashboard-post')->assertNotFound();

        Livewire::test(Index::class)->set('status', 'scheduled')->assertSee('مقال جديد من لوحة التحكم');
    }

    public function test_body_is_required_and_html_is_stripped(): void
    {
        $this->actingAs($this->admin());

        Livewire::test(Form::class)->set('form.title_ar', 'x')->set('form.slug', 'x')->call('save')->assertHasErrors('form.body_ar');

        $post = Post::factory()->create(['body_ar' => "مرحبا <script>alert(1)</script>"]);
        $this->get('/blog/'.$post->slug)->assertOk()->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_categories_with_posts_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin());
        $category = BlogCategory::create(['slug' => 'news', 'name_ar' => 'أخبار']);
        Post::factory()->create(['blog_category_id' => $category->id]);

        Livewire::test(Categories::class)->call('delete', $category->id)->assertDispatched('notify', type: 'error');
        $this->assertModelExists($category);
    }
}
