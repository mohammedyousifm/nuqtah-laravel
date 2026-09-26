<?php

namespace App\Livewire\Admin\Services;

use App\Livewire\Admin\Concerns\ContentList;
use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('الخدمات')]
class Index extends Component
{
    use ContentList;

    protected function modelClass(): string
    {
        return Service::class;
    }

    protected function searchColumns(): array
    {
        return ['title_ar', 'title_en', 'slug'];
    }

    public function render()
    {
        return view('livewire.admin.services.index', ['services' => $this->listQuery()->get()]);
    }
}
