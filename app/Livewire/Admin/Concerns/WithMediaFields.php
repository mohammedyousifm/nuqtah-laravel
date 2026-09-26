<?php

namespace App\Livewire\Admin\Concerns;

use App\Models\Media;
use Livewire\Attributes\On;

/**
 * Receives selections from the global media picker (<livewire:admin.media-picker />).
 */
trait WithMediaFields
{
    /** @return array<string, bool> property path => accepts multiple images */
    abstract protected function mediaFields(): array;

    #[On('media-selected')]
    public function mediaSelected(string $field, array $ids): void
    {
        $fields = $this->mediaFields();
        if (! array_key_exists($field, $fields)) {
            return; // only fields this form declares can be set
        }

        $ids = Media::whereKey(array_map('intval', $ids))->pluck('id')->all();

        if ($fields[$field]) {
            $current = (array) data_get($this, $field, []);
            data_set($this, $field, array_values(array_unique([...$current, ...$ids])));
        } else {
            data_set($this, $field, $ids[0] ?? null);
        }
    }
}
