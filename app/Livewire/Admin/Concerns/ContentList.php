<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;

/**
 * Common behaviour for sortable content tables: search, published filter, quick publish toggle, delete.
 * Drag-and-drop ordering is only offered while no filter is active, so positions stay meaningful.
 */
trait ContentList
{
    use Toasts, WithReordering;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    /** @return class-string<\Illuminate\Database\Eloquent\Model> */
    abstract protected function modelClass(): string;

    /** Columns searched by the search box. */
    abstract protected function searchColumns(): array;

    public function mountContentList(): void
    {
        $this->authorize('viewAny', $this->modelClass());
    }

    protected function reorderQuery(): Builder
    {
        return ($this->modelClass())::query();
    }

    public function canSort(): bool
    {
        return $this->search === '' && $this->status === '';
    }

    protected function listQuery(): Builder
    {
        return ($this->modelClass())::query()
            ->when($this->search !== '', fn ($q) => $q->where(function ($q) {
                foreach ($this->searchColumns() as $column) {
                    $q->orWhere($column, 'like', "%{$this->search}%");
                }
            }))
            ->when($this->status !== '', fn ($q) => $q->where('is_published', $this->status === 'published'))
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function togglePublished(int $id): void
    {
        $model = ($this->modelClass())::findOrFail($id);
        $this->authorize('update', $model);
        $model->update(['is_published' => ! $model->is_published]);
        $this->toast($model->is_published ? 'تم النشر.' : 'تم الإخفاء من الموقع.');
    }

    public function delete(int $id): void
    {
        $model = ($this->modelClass())::findOrFail($id);
        $this->authorize('delete', $model);
        $model->delete();
        $this->toast(__('admin.deleted'));
    }
}
