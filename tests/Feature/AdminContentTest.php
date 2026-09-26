<?php

namespace Tests\Feature;

use App\Livewire\Admin;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\Section;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Statistic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = $this->admin();
        $this->actingAs($this->user);
    }

    public function test_services_can_be_created_edited_and_hidden(): void
    {
        Livewire::test(Admin\Services\Form::class)
            ->set('form.title_ar', 'خدمة اختبار')
            ->set('form.title_en', 'Test Service')
            ->set('form.short_ar', 'وصف قصير')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect();

        $service = Service::where('slug', 'test-service')->firstOrFail();
        $this->get('/services/test-service')->assertOk()->assertSee('خدمة اختبار');

        Livewire::test(Admin\Services\Form::class, ['service' => $service])
            ->set('form.title_ar', 'خدمة معدّلة')
            ->set('seo.title_ar', 'عنوان SEO مخصص')
            ->call('save')
            ->assertHasNoErrors();
        $this->get('/services/test-service')->assertSee('خدمة معدّلة')->assertSee('<title>عنوان SEO مخصص', false);

        Livewire::test(Admin\Services\Index::class)->call('togglePublished', $service->id);
        $this->get('/services/test-service')->assertNotFound();
    }

    public function test_service_slugs_must_be_unique_and_url_safe(): void
    {
        Service::factory()->create(['slug' => 'taken']);

        Livewire::test(Admin\Services\Form::class)
            ->set('form.title_ar', 'x')->set('form.slug', 'taken')->call('save')->assertHasErrors(['form.slug' => 'unique']);
        Livewire::test(Admin\Services\Form::class)
            ->set('form.title_ar', 'x')->set('form.slug', '')->set('form.title_en', '')->call('save')->assertHasErrors('form.slug');
    }

    public function test_items_can_be_reordered(): void
    {
        $a = Service::factory()->create(['sort_order' => 1]);
        $b = Service::factory()->create(['sort_order' => 2]);
        $c = Service::factory()->create(['sort_order' => 3]);

        Livewire::test(Admin\Services\Index::class)->call('reorder', $c->id, 0);

        $this->assertSame([$c->id, $a->id, $b->id], Service::ordered()->pluck('id')->all());
    }

    public function test_hero_section_and_its_items_are_editable(): void
    {
        Section::create(['key' => 'hero', 'title_ar' => 'قديم']);

        Livewire::test(Admin\Sections\Edit::class, ['key' => 'hero'])
            ->set('form.title_ar', 'نحوّل فكرتك إلى موقع احترافي يزيد مبيعاتك')
            ->set('form.highlight_ar', 'موقع احترافي')
            ->call('addItem')
            ->set('items.0.title_ar', 'متجاوب مع الجوال')
            ->call('save')
            ->assertHasNoErrors();

        $hero = Section::where('key', 'hero')->with('items')->first();
        $this->assertSame('متجاوب مع الجوال', $hero->items->first()->title_ar);
        $this->get('/')->assertSee('<span class="bg-linear-to-l', false)->assertSee('متجاوب مع الجوال');
    }

    public function test_statistics_are_managed_from_the_dashboard(): void
    {
        Livewire::test(Admin\Statistics::class)
            ->call('create')
            ->set('form.value', 120)
            ->set('form.suffix', '+')
            ->set('form.label_ar', 'عميل سعيد')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('statistics', ['value' => 120, 'label_ar' => 'عميل سعيد']);
        $this->get('/')->assertSee('data-counter="120"', false);
    }

    public function test_portfolio_projects_with_gallery(): void
    {
        $category = PortfolioCategory::create(['slug' => 'websites', 'name_ar' => 'مواقع']);
        $media = Media::create(['disk' => 'uploads', 'path' => 'x.webp', 'original_name' => 'x.webp', 'mime_type' => 'image/webp', 'size' => 10]);

        Livewire::test(Admin\Portfolio\Form::class)
            ->set('form.name_ar', 'مشروع اختبار')
            ->set('form.name_en', 'Test Project')
            ->set('form.portfolio_category_id', $category->id)
            ->set('form.technologies', 'Laravel, Livewire')
            ->dispatch('media-selected', field: 'gallery', ids: [$media->id])
            ->call('save')
            ->assertHasNoErrors();

        $project = PortfolioProject::where('slug', 'test-project')->firstOrFail();
        $this->assertSame(['Laravel', 'Livewire'], $project->technologies);
        $this->assertSame([$media->id], $project->gallery()->pluck('media.id')->all());
        $this->get('/portfolio/test-project')->assertOk()->assertSee('مشروع اختبار');
    }

    public function test_media_picker_only_fills_declared_fields(): void
    {
        $media = Media::create(['disk' => 'uploads', 'path' => 'x.webp', 'original_name' => 'x.webp', 'mime_type' => 'image/webp', 'size' => 10]);

        Livewire::test(Admin\Services\Form::class)
            ->dispatch('media-selected', field: 'form.image_id', ids: [$media->id])
            ->assertSet('form.image_id', $media->id)
            ->dispatch('media-selected', field: 'form.slug', ids: [$media->id])
            ->assertSet('form.slug', null);
    }

    public function test_uploads_are_converted_to_webp_with_responsive_sizes(): void
    {
        Livewire::test(Admin\MediaLibrary::class)
            ->set('uploads', [UploadedFile::fake()->image('photo.jpg', 2000, 1200)])
            ->assertHasNoErrors();

        $media = Media::firstOrFail();
        $this->assertSame('image/webp', $media->mime_type);
        $this->assertSame([480, 960, 1600], array_keys($media->variants));
        Storage::disk('uploads')->assertExists($media->path);
    }

    public function test_non_images_are_rejected(): void
    {
        Livewire::test(Admin\MediaLibrary::class)
            ->set('uploads', [UploadedFile::fake()->create('script.php', 10, 'text/x-php')])
            ->assertHasErrors('uploads.0');
        $this->assertSame(0, Media::count());
    }

    public function test_media_in_use_cannot_be_deleted(): void
    {
        $media = Media::create(['disk' => 'uploads', 'path' => 'x.webp', 'original_name' => 'x.webp', 'mime_type' => 'image/webp', 'size' => 10]);
        Service::factory()->create(['image_id' => $media->id]);

        Livewire::test(Admin\MediaLibrary::class)->call('delete', $media->id)->assertDispatched('notify', type: 'error');
        $this->assertModelExists($media);
    }

    public function test_contact_messages_can_be_read_replied_and_deleted(): void
    {
        $message = ContactMessage::create(['name' => 'عميل', 'phone' => '0540000000', 'service' => 'web-design', 'message' => 'نص الرسالة هنا']);

        $component = Livewire::test(Admin\Messages::class)->assertSee('عميل');
        $component->call('view', $message->id);
        $this->assertSame('read', $message->fresh()->status);

        $component->call('markReplied', $message->id);
        $this->assertSame('replied', $message->fresh()->status);

        $component->set('showMessage', false)->set('viewingId', null)
            ->set('search', 'غير موجود')->assertDontSee('نص الرسالة هنا')
            ->set('search', 'عميل')->assertSee('نص الرسالة هنا');

        $component->call('delete', $message->id);
        $this->assertModelMissing($message);
    }

    public function test_site_settings_drive_the_public_contact_details(): void
    {
        Livewire::test(Admin\Settings::class)
            ->set('settings.site_name_ar', 'نقطة ويب')
            ->set('settings.phone', '+966 55 111 2222')
            ->set('settings.whatsapp', '+966 55 111 2222')
            ->set('settings.email', 'hello@example.com')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame('hello@example.com', SiteSetting::where('key', 'email')->value('value'));
        $this->get('/contact')->assertSee('+966 55 111 2222')->assertSee('https://wa.me/966551112222', false)->assertSee('hello@example.com');
    }

    public function test_settings_reject_invalid_analytics_ids(): void
    {
        Livewire::test(Admin\Settings::class)
            ->set('settings.site_name_ar', 'نقطة ويب')
            ->set('settings.google_analytics_id', '<script>')
            ->call('save')
            ->assertHasErrors('settings.google_analytics_id');
    }

    public function test_admins_cannot_delete_or_demote_themselves(): void
    {
        Livewire::test(Admin\Users::class)->call('delete', $this->user->id)->assertForbidden();

        Livewire::test(Admin\Users::class)->call('edit', $this->user->id)->set('form.role', 'editor')->call('save');
        $this->assertTrue($this->user->fresh()->isAdmin());
    }

    public function test_new_users_need_a_strong_password(): void
    {
        Livewire::test(Admin\Users::class)
            ->call('create')
            ->set('form.name', 'محرر')->set('form.email', 'editor@example.com')->set('form.password', '123')
            ->call('save')
            ->assertHasErrors('form.password');

        Livewire::test(Admin\Users::class)
            ->call('create')
            ->set('form.name', 'محرر')->set('form.email', 'editor@example.com')->set('form.password', 'strongpass123')
            ->call('save')
            ->assertHasNoErrors();
        $this->assertTrue(User::where('email', 'editor@example.com')->first()->canManageContent());
    }

    public function test_editors_cannot_change_settings_through_livewire(): void
    {
        $this->actingAs($this->editor());
        Livewire::test(Admin\Settings::class)->assertForbidden();
        Livewire::test(Admin\Users::class)->assertForbidden();
    }

    public function test_statistic_values_must_be_numbers(): void
    {
        Livewire::test(Admin\Statistics::class)->call('create')->set('form.value', 'abc')->set('form.label_ar', 'x')->call('save')->assertHasErrors('form.value');
        $this->assertSame(0, Statistic::count());
    }
}
