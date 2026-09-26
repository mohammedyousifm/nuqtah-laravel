<?php

namespace App\Livewire\Admin;

use App\Http\Requests\Admin\FaqRequest;
use App\Livewire\Admin\Concerns\InlineCrud;
use App\Models\Faq;
use App\Models\Service;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('الأسئلة الشائعة')]
class Faqs extends Component
{
    use InlineCrud;

    /** '' = all, 'home', or a service id */
    #[Url(except: '')]
    public string $filter = '';

    protected function modelClass(): string
    {
        return Faq::class;
    }

    protected function requestClass(): string
    {
        return FaqRequest::class;
    }

    protected function defaults(): array
    {
        return ['question_ar' => '', 'question_en' => '', 'answer_ar' => '', 'answer_en' => '', 'service_id' => null, 'show_on_home' => true, 'is_published' => true];
    }

    public function render()
    {
        return view('livewire.admin.faqs', [
            'faqs' => Faq::with('service')->ordered()
                ->when($this->filter === 'home', fn ($q) => $q->where('show_on_home', true))
                ->when(is_numeric($this->filter), fn ($q) => $q->where('service_id', (int) $this->filter))
                ->get(),
            'services' => Service::ordered()->get(['id', 'title_ar']),
        ]);
    }
}
