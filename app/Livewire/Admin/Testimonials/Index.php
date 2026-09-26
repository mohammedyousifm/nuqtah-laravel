<?php

namespace App\Livewire\Admin\Testimonials;

use App\Livewire\Admin\Concerns\ContentList;
use App\Models\Testimonial;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('آراء العملاء')]
class Index extends Component
{
    use ContentList;

    protected function modelClass(): string
    {
        return Testimonial::class;
    }

    protected function searchColumns(): array
    {
        return ['name_ar', 'name_en', 'company_ar', 'company_en', 'body_ar'];
    }

    public function render()
    {
        return view('livewire.admin.testimonials.index', ['testimonials' => $this->listQuery()->with('avatar')->get()]);
    }
}
