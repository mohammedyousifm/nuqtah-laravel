<?php

namespace App\Livewire\Admin\Services;

use App\Http\Requests\Admin\ServiceRequest;
use App\Livewire\Admin\Concerns\ManagesSeo;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Form extends Component
{
    use ManagesSeo, Toasts, WithMediaFields;

    public ?Service $service = null;

    public array $form = [];

    public function mount(?Service $service = null): void
    {
        $this->service = $service?->exists ? $service->load('seo') : null;
        $this->authorize($this->service ? 'update' : 'create', $this->service ?? Service::class);

        $fields = array_keys(ServiceRequest::rulesFor());
        $this->form = collect($fields)->mapWithKeys(fn ($f) => [$f => $this->service?->{$f}])->all();
        $this->form['icon'] ??= 'monitor';
        $this->form['is_published'] = $this->service?->is_published ?? true;
        $this->form['is_featured'] = (bool) $this->service?->is_featured;
        $this->fillSeo($this->service?->seo);
    }

    protected function mediaFields(): array
    {
        return ['form.image_id' => false, 'seo.og_image_id' => false];
    }

    /** Suggest a slug from the English (or Arabic) title while creating. */
    public function updatedForm(mixed $value, string $key): void
    {
        if ($key === 'title_en' && ! $this->service && blank($this->form['slug'])) {
            $this->form['slug'] = Str::slug((string) $value);
        }
    }

    public function save(): void
    {
        $this->authorize($this->service ? 'update' : 'create', $this->service ?? Service::class);
        $this->form['slug'] = Str::slug((string) ($this->form['slug'] ?: $this->form['title_en'])) ?: $this->form['slug'];

        $data = $this->validate(
            ServiceRequest::prefixed('form', $this->service) + $this->seoRules(),
            [],
            ServiceRequest::prefixedAttributes('form')
        );

        $isNew = ! $this->service;
        $service = DB::transaction(function () use ($data) {
            $values = array_map(fn ($v) => $v === '' ? null : $v, $data['form']);
            $service = $this->service ? tap($this->service)->update($values) : Service::create($values);
            $this->saveSeo($service);

            return $service;
        });

        if ($isNew) {
            $this->flashToast(__('admin.created'));
            $this->redirectRoute('admin.services.edit', $service->id, navigate: true);

            return;
        }
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        return view('livewire.admin.services.form')->title($this->service ? 'تعديل خدمة' : 'خدمة جديدة');
    }
}
