<?php

namespace App\Livewire\Admin\Portfolio;

use App\Livewire\Admin\Concerns\ContentList;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Title('الأعمال')]
class Index extends Component
{
    use ContentList;

    #[Url(except: '')]
    public string $category = '';

    protected function modelClass(): string
    {
        return PortfolioProject::class;
    }

    protected function searchColumns(): array
    {
        return ['name_ar', 'name_en', 'slug', 'client_name'];
    }

    public function canSort(): bool
    {
        return $this->search === '' && $this->status === '' && $this->category === '';
    }

    public function render()
    {
        return view('livewire.admin.portfolio.index', [
            'projects' => $this->listQuery()
                ->with(['category', 'image'])
                ->when($this->category !== '', fn ($q) => $q->where('portfolio_category_id', $this->category))
                ->get(),
            'categories' => PortfolioCategory::ordered()->get(),
        ]);
    }
}
