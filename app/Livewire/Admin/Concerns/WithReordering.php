<?php

namespace App\Livewire\Admin\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Drag-and-drop ordering via Livewire's wire:sort. The list view calls reorder($id, $position).
 */
trait WithReordering
{
    /** Rows that share one ordering (e.g. all services, or the items of one section). */
    abstract protected function reorderQuery(): Builder;

    public function reorder(int|string $id, int $position): void
    {
        $query = $this->reorderQuery();
        $this->authorize('update', $query->getModel());

        $ids = $query->orderBy('sort_order')->orderBy('id')->pluck('id')->map(fn ($v) => (int) $v)->all();
        if (! in_array((int) $id, $ids, true)) {
            return;
        }

        $ids = array_values(array_diff($ids, [(int) $id]));
        array_splice($ids, max(0, min($position, count($ids))), 0, [(int) $id]);

        DB::transaction(function () use ($query, $ids) {
            foreach ($ids as $index => $rowId) {
                $query->getModel()->newQuery()->whereKey($rowId)->update(['sort_order' => $index + 1]);
            }
        });

        $this->toast(__('admin.reordered'));
    }
}
