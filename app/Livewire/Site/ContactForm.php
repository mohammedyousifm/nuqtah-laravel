<?php

namespace App\Livewire\Site;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\Service;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class ContactForm extends Component
{
    public string $name = '';

    public string $phone = '';

    public string $email = '';

    public string $service = '';

    public string $message = '';

    /** Honeypot: real visitors never see or fill this field. */
    public string $website = '';

    public bool $sent = false;

    /** Submissions allowed per visitor per 10 minutes. */
    protected const MAX_ATTEMPTS = 3;

    public function mount(): void
    {
        $this->pickService((string) request()->query('service', ''));
    }

    #[On('pick-service')]
    public function pickService(string $service): void
    {
        if (in_array($service, ContactMessageRequest::serviceOptions(), true)) {
            $this->service = $service;
            $this->resetValidation('service');
        }
    }

    #[Computed]
    public function services()
    {
        return Service::published()->ordered()->get(['id', 'slug', 'title_ar', 'title_en']);
    }

    public function updated(string $property): void
    {
        // Re-validate a field as soon as it is corrected.
        if ($this->getErrorBag()->has($property)) {
            $this->validateOnly($property, $this->rules(), ContactMessageRequest::customMessages(), ContactMessageRequest::attributeNames());
        }
    }

    public function submit(): void
    {
        if ($this->website !== '') {
            $this->sent = true; // silently drop bot submissions

            return;
        }

        $key = 'contact:'.sha1((string) request()->ip());
        if (RateLimiter::tooManyAttempts($key, self::MAX_ATTEMPTS)) {
            $this->addError('form', __('site.form.throttled', ['seconds' => RateLimiter::availableIn($key)]));

            return;
        }

        $data = $this->validate($this->rules(), ContactMessageRequest::customMessages(), ContactMessageRequest::attributeNames());
        RateLimiter::hit($key, 600);

        $contact = ContactMessage::create([
            ...$data,
            'locale' => app()->getLocale(),
            'ip_hash' => hash('sha256', (string) request()->ip().config('app.key')),
            'user_agent' => str((string) request()->userAgent())->limit(250)->toString(),
        ]);

        $this->notifyTeam($contact);

        $this->reset(['name', 'phone', 'email', 'service', 'message']);
        $this->sent = true;
    }

    public function again(): void
    {
        $this->sent = false;
    }

    protected function rules(): array
    {
        return ContactMessageRequest::rulesFor(ContactMessageRequest::serviceOptions());
    }

    protected function notifyTeam(ContactMessage $contact): void
    {
        $to = settings()->get('notify_email') ?: settings()->get('email');
        if (! $to) {
            return;
        }

        try {
            Mail::to($to)->send(new NewContactMessage($contact));
        } catch (Throwable $e) {
            report($e); // the message is already saved; mail problems must not fail the form
        }
    }

    public function render()
    {
        return view('livewire.site.contact-form');
    }
}
