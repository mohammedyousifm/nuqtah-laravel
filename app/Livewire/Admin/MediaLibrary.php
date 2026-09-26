<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\HandlesUploads;
use App\Livewire\Admin\Concerns\Toasts;
use App\Models\Media;
use App\Support\MediaService;
use App\Support\MediaUsage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('مكتبة الوسائط')]
class MediaLibrary extends Component
{
    use HandlesUploads, Toasts, WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(as: 'missing', except: false)]
    public bool $missingAlt = false;

    public ?int $editingId = null;

    public bool $showEdit = false;

    public array $form = ['title' => '', 'alt_ar' => '', 'alt_en' => ''];

    public function mount(): void
    {
        $this->authorize('viewAny', Media::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedUploads(): void
    {
        $this->storeUploads();
        $this->resetPage();
    }

    public function edit(int $id): void
    {
        $media = Media::findOrFail($id);
        $this->editingId = $media->id;
        $this->form = $media->only(['title', 'alt_ar', 'alt_en']);
        $this->resetValidation();
        $this->showEdit = true;
    }

    public function save(): void
    {
        $media = Media::findOrFail($this->editingId);
        $this->authorize('update', $media);
        $data = $this->validate([
            'form.title' => ['nullable', 'string', 'max:255'],
            'form.alt_ar' => ['nullable', 'string', 'max:255'],
            'form.alt_en' => ['nullable', 'string', 'max:255'],
        ], [], ['form.title' => 'العنوان', 'form.alt_ar' => 'النص البديل (عربي)', 'form.alt_en' => 'النص البديل (إنجليزي)']);

        $media->update($data['form']);
        $this->showEdit = false;
        $this->toast(__('admin.saved'));
    }

    public function delete(int $id): void
    {
        $media = Media::findOrFail($id);
        $this->authorize('delete', $media);

        if ($usedIn = MediaUsage::for($media)) {
            $this->toast('لا يمكن حذف الصورة لأنها مستخدمة في: '.implode('، ', $usedIn), 'error');

            return;
        }

        app(MediaService::class)->delete($media);
        $this->showEdit = false;
        $this->toast(__('admin.deleted'));
    }

    public function render()
    {
        $items = Media::query()
            ->when($this->missingAlt, fn ($q) => $q->where(fn ($q) => $q->whereNull('alt_ar')->orWhere('alt_ar', '')))
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('title', 'like', "%{$this->search}%")
                ->orWhere('original_name', 'like', "%{$this->search}%")
                ->orWhere('alt_ar', 'like', "%{$this->search}%")))
            ->latest('id')
            ->paginate(30);

        return view('livewire.admin.media-library', [
            'items' => $items,
            'editing' => $this->editingId ? Media::find($this->editingId) : null,
        ]);
    }
}
