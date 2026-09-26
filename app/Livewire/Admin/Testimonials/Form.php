<?php

namespace App\Livewire\Admin\Testimonials;

use App\Http\Requests\Admin\TestimonialRequest;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\Testimonial;
use Livewire\Component;

class Form extends Component
{
    use Toasts, WithMediaFields;

    public ?Testimonial $testimonial = null;

    public array $form = [];

    public function mount(?Testimonial $testimonial = null): void
    {
        $this->testimonial = $testimonial?->exists ? $testimonial : null;
        $this->authorize($this->testimonial ? 'update' : 'create', $this->testimonial ?? Testimonial::class);

        $fields = array_keys(TestimonialRequest::rulesFor());
        $this->form = collect($fields)->mapWithKeys(fn ($f) => [$f => $this->testimonial?->{$f}])->all();
        $this->form['rating'] ??= 5;
        $this->form['is_published'] = $this->testimonial?->is_published ?? true;
    }

    protected function mediaFields(): array
    {
        return ['form.avatar_id' => false, 'form.logo_id' => false];
    }

    public function save(): void
    {
        $this->authorize($this->testimonial ? 'update' : 'create', $this->testimonial ?? Testimonial::class);
        $data = $this->validate(TestimonialRequest::prefixed('form'), [], TestimonialRequest::prefixedAttributes('form'));
        $values = array_map(fn ($v) => $v === '' ? null : $v, $data['form']);

        if ($this->testimonial) {
            $this->testimonial->update($values);
            $this->toast(__('admin.saved'));

            return;
        }

        $testimonial = Testimonial::create($values);
        $this->flashToast(__('admin.created'));
        $this->redirectRoute('admin.testimonials.edit', $testimonial->id, navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.testimonials.form')->title($this->testimonial ? 'تعديل رأي' : 'رأي جديد');
    }
}
