<?php

namespace App\Livewire\Admin\Portfolio;

use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithReordering;
use App\Models\PortfolioCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('تصنيفات الأعمال')]
class Categories extends Component
{
    use Toasts, WithReordering;

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = ['name_ar' => '', 'name_en' => '', 'slug' => ''];

    public function mount(): void
    {
        $this->authorize('viewAny', PortfolioCategory::class);
    }

    protected function reorderQuery(): Builder
    {
        return PortfolioCategory::query();
    }

    public function create(): void
    {
        $this->editingId = null;
        $this->form = ['name_ar' => '', 'name_en' => '', 'slug' => ''];
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $category = PortfolioCategory::findOrFail($id);
        $this->editingId = $category->id;
        $this->form = $category->only(['name_ar', 'name_en', 'slug']);
        $this->resetValidation();
        $this->showForm = true;
    }

    public function save(): void
    {
        $category = $this->editingId ? PortfolioCategory::findOrFail($this->editingId) : null;
        $this->authorize($category ? 'update' : 'create', $category ?? PortfolioCategory::class);
        $this->form['slug'] = Str::slug((string) ($this->form['slug'] ?: $this->form['name_en']));

        $data = $this->validate([
            'form.name_ar' => ['required', 'string', 'max:255'],
            'form.name_en' => ['nullable', 'string', 'max:255'],
            'form.slug' => ['required', 'string', 'max:120', 'alpha_dash:ascii', Rule::unique('portfolio_categories', 'slug')->ignore($category)],
        ], [], ['form.name_ar' => 'الاسم (عربي)', 'form.name_en' => 'الاسم (إنجليزي)', 'form.slug' => 'الرابط المختصر']);

        if ($category) {
            $category->update($data['form']);
        } else {
            PortfolioCategory::create($data['form'] + ['sort_order' => (int) PortfolioCategory::max('sort_order') + 1]);
        }

        $this->showForm = false;
        $this->toast(__('admin.saved'));
    }

    public function delete(int $id): void
    {
        $category = PortfolioCategory::withCount('projects')->findOrFail($id);
        $this->authorize('delete', $category);
        if ($category->projects_count > 0) {
            $this->toast('لا يمكن حذف تصنيف يحتوي على مشاريع. انقل المشاريع لتصنيف آخر أولاً.', 'error');

            return;
        }
        $category->delete();
        $this->toast(__('admin.deleted'));
    }

    public function render()
    {
        return view('livewire.admin.portfolio.categories', [
            'categories' => PortfolioCategory::ordered()->withCount('projects')->get(),
        ]);
    }
}
