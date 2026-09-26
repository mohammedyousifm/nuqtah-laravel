<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\Toasts;
use App\Models\ContactMessage;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('رسائل التواصل')]
class Messages extends Component
{
    use Toasts, WithPagination;

    #[Url(except: '')]
    public string $search = '';

    #[Url(except: '')]
    public string $status = '';

    public ?int $viewingId = null;

    public bool $showMessage = false;

    public function mount(): void
    {
        $this->authorize('viewAny', ContactMessage::class);
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    public function view(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $this->authorize('view', $message);
        $message->markRead();
        $this->viewingId = $message->id;
        $this->showMessage = true;
    }

    public function markReplied(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $this->authorize('update', $message);
        $message->markReplied();
        $this->toast('تم تعليم الرسالة كمُردود عليها.');
    }

    public function markUnread(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $this->authorize('update', $message);
        $message->update(['status' => 'new', 'read_at' => null, 'replied_at' => null]);
        $this->showMessage = false;
        $this->toast('تم تعليم الرسالة كغير مقروءة.');
    }

    public function delete(int $id): void
    {
        $message = ContactMessage::findOrFail($id);
        $this->authorize('delete', $message);
        $message->delete();
        $this->showMessage = false;
        $this->toast(__('admin.deleted'));
    }

    public function render()
    {
        $messages = ContactMessage::query()
            ->when($this->search !== '', fn ($q) => $q->where(fn ($q) => $q
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('phone', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->orWhere('message', 'like', "%{$this->search}%")))
            ->when(in_array($this->status, ContactMessage::STATUSES, true), fn ($q) => $q->where('status', $this->status))
            ->latest()
            ->paginate(15);

        return view('livewire.admin.messages', [
            'messages' => $messages,
            'viewing' => $this->viewingId ? ContactMessage::find($this->viewingId) : null,
            'counts' => ContactMessage::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'serviceNames' => \App\Models\Service::pluck('title_ar', 'slug')->merge(['consultation' => 'استشارة مجانية', 'other' => 'أخرى']),
        ]);
    }
}
