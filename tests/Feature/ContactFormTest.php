<?php

namespace Tests\Feature;

use App\Livewire\Site\ContactForm;
use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Service::factory()->create(['slug' => 'web-design']);
        RateLimiter::clear('contact:'.sha1('127.0.0.1'));
    }

    public function test_required_fields_are_validated(): void
    {
        Livewire::test(ContactForm::class)
            ->call('submit')
            ->assertHasErrors(['name' => 'required', 'phone' => 'required', 'service' => 'required', 'message' => 'required']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_invalid_phone_and_email_are_rejected(): void
    {
        Livewire::test(ContactForm::class)
            ->set('phone', 'abc')
            ->set('email', 'not-an-email')
            ->call('submit')
            ->assertHasErrors(['phone', 'email']);
    }

    public function test_a_valid_request_is_stored_and_the_team_is_notified(): void
    {
        Mail::fake();
        SiteSetting::putMany(['notify_email' => 'team@example.com'], 'contact');

        Livewire::test(ContactForm::class)
            ->set('name', 'عميل تجريبي')
            ->set('phone', '0540539883')
            ->set('email', 'client@example.com')
            ->set('service', 'web-design')
            ->set('message', 'أرغب في تصميم موقع لشركتي')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('sent', true);

        $this->assertDatabaseHas('contact_messages', ['name' => 'عميل تجريبي', 'service' => 'web-design', 'status' => 'new']);
        Mail::assertSent(NewContactMessage::class, fn ($mail) => $mail->hasTo('team@example.com') && $mail->hasReplyTo('client@example.com'));
    }

    public function test_service_links_preselect_the_service(): void
    {
        // Service pages link to /contact?service={slug}: the form mounts with that service selected.
        $this->get('/contact?service=web-design')->assertOk()->assertSee('&quot;service&quot;:&quot;web-design&quot;', false);
        $this->get('/contact?service=not-a-service')->assertOk()->assertSee('&quot;service&quot;:&quot;&quot;', false);

        Livewire::test(ContactForm::class)->dispatch('pick-service', service: 'consultation')->assertSet('service', 'consultation');
        Livewire::test(ContactForm::class)->dispatch('pick-service', service: 'hacker-value')->assertSet('service', '');
    }

    public function test_honeypot_submissions_are_silently_dropped(): void
    {
        Livewire::test(ContactForm::class)->set('website', 'spam.example')->call('submit')->assertSet('sent', true);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_submissions_are_rate_limited(): void
    {
        Mail::fake();
        $component = Livewire::test(ContactForm::class);

        foreach (range(1, 4) as $i) {
            $component->set('name', 'اختبار')->set('phone', '0540539883')->set('service', 'web-design')->set('message', 'رسالة رقم '.$i.' للاختبار')->call('submit');
        }

        $component->assertHasErrors('form');
        $this->assertSame(3, ContactMessage::count());
    }
}
