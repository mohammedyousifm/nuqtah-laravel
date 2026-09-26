<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\HandlesUploads;
use App\Livewire\Admin\Concerns\Toasts;
use App\Models\Media;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Global image chooser. Open it from any form with:
 *   $dispatch('open-media-picker', { field: 'form.image_id', multiple: false })
 * It answers with the 'media-selected' event ({ field, ids }).
 */
class MediaPicker extends Component
{
    use HandlesUploads, Toasts;

    public bool $open = false;

    public ?string $field = null;

    public bool $multiple = false;

    public array $selected = [];

    public string $search = '';

    public int $perPage = 24;

    #[On('open-media-picker')]
    public function openPicker(string $field, bool $multiple = false): void
    {
        $this->authorize('viewAny', Media::class);
        $this->field = $field;
        $this->multiple = $multiple;
        $this->selected = [];
        $this->search = '';
        $this->perPage = 24;
        $this->open = true;
    }

    public function toggle(int $id): void
    {
        if (in_array($id, $this->selected, true)) {
            $this->selected = array_values(array_diff($this->selected, [$id]));
        } else {
            $this->selected = $this->multiple ? [...$this->selected, $id] : [$id];
        }
    }

    public function updatedUploads(): void
    {
        $stored = $this->storeUploads();
        foreach ($stored as $media) {
            $this->multiple ? $this->selected[] = $media->id : $this->selected = [$media->id];
        }
        unset($this->items);
    }

    public function updatedSearch(): void
    {
        $this->perPage = 24;
    }

    public function loadMore(): void
    {
        $this->perPage += 24;
    }

    public function choose(): void
    {
        if ($this->field && $this->selected) {
            $this->dispatch('media-selected', field: $this->field, ids: $this->selected);
        }
        $this->open = false;
    }

    #[Computed]
    public function items()
    {
        return Media::query()
            ->where('mime_type', 'like', 'image/%')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('original_name', 'like', "%{$this->search}%")
                ->orWhere('alt_ar', 'like', "%{$this->search}%")))
            ->latest('id')
            ->limit($this->perPage + 1)
            ->get();
    }

    public function render()
    {
        return view('livewire.admin.media-picker');
    }
}
