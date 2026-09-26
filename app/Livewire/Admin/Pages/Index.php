<?php

namespace App\Livewire\Admin\Pages;

use App\Livewire\Admin\Concerns\ContentList;
use App\Models\Page;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('الصفحات')]
class Index extends Component
{
    use ContentList;

    protected function modelClass(): string
    {
        return Page::class;
    }

    protected function searchColumns(): array
    {
        return ['title_ar', 'title_en', 'slug'];
    }

    public function render()
    {
        return view('livewire.admin.pages.index', ['pages' => $this->listQuery()->get()]);
    }
}
