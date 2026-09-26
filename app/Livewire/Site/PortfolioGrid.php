<?php

namespace App\Livewire\Site;

use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Portfolio grid with category filters. The first render is plain server HTML, so every
 * project is crawlable; filtering then happens over Livewire without a page reload.
 */
class PortfolioGrid extends Component
{
    #[Url(as: 'type', except: 'all')]
    public string $category = 'all';

    /** Maximum projects to show (homepage preview); null = all. */
    #[Locked]
    public ?int $limit = null;

    public function filter(string $slug): void
    {
        $this->category = $slug === 'all' || $this->categories->contains('slug', $slug) ? $slug : 'all';
    }

    /** Only categories that have visible projects. */
    #[Computed]
    public function categories()
    {
        return PortfolioCategory::ordered()->whereHas('projects', fn ($q) => $q->visible())->get();
    }

    #[Computed]
    public function projects()
    {
        return PortfolioProject::visible()
            ->ordered()
            ->with(['category', 'image'])
            ->when($this->category !== 'all', fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $this->category)))
            ->when($this->limit, fn ($q) => $q->limit($this->limit))
            ->get();
    }

    public function render()
    {
        return view('livewire.site.portfolio-grid');
    }
}
