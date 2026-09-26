<?php

namespace App\Livewire\Admin;

use App\Http\Requests\Admin\SocialLinkRequest;
use App\Livewire\Admin\Concerns\InlineCrud;
use App\Models\SocialLink;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('التواصل الاجتماعي')]
class SocialLinks extends Component
{
    use InlineCrud;

    protected function modelClass(): string
    {
        return SocialLink::class;
    }

    protected function requestClass(): string
    {
        return SocialLinkRequest::class;
    }

    protected function defaults(): array
    {
        return ['platform' => 'instagram', 'label' => '', 'url' => '', 'is_active' => true];
    }

    public function render()
    {
        return view('livewire.admin.social-links', ['links' => SocialLink::ordered()->get()]);
    }
}
