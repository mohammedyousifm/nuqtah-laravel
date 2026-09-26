<?php

namespace App\Livewire\Admin;

use App\Http\Requests\Admin\ProcessStepRequest;
use App\Livewire\Admin\Concerns\InlineCrud;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\ProcessStep;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('كيف نعمل')]
class ProcessSteps extends Component
{
    use InlineCrud, WithMediaFields;

    protected function modelClass(): string
    {
        return ProcessStep::class;
    }

    protected function requestClass(): string
    {
        return ProcessStepRequest::class;
    }

    protected function defaults(): array
    {
        return ['icon' => 'chat', 'title_ar' => '', 'title_en' => '', 'description_ar' => '', 'description_en' => '', 'image_id' => null, 'is_published' => true];
    }

    protected function mediaFields(): array
    {
        return ['form.image_id' => false];
    }

    public function render()
    {
        return view('livewire.admin.process-steps', ['steps' => ProcessStep::ordered()->get()]);
    }
}
