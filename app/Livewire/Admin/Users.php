<?php

namespace App\Livewire\Admin;

use App\Http\Requests\Admin\UserRequest;
use App\Livewire\Admin\Concerns\InlineCrud;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('المستخدمون')]
class Users extends Component
{
    use InlineCrud;

    protected function modelClass(): string
    {
        return User::class;
    }

    protected function requestClass(): string
    {
        return UserRequest::class;
    }

    protected function defaults(): array
    {
        return ['name' => '', 'email' => '', 'role' => 'editor', 'is_active' => true, 'password' => ''];
    }

    protected function reorderQuery(): Builder
    {
        abort(404); // users are not ordered
    }

    public function edit(int $id): void
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);
        $this->editingId = $user->id;
        $this->form = $user->only(['name', 'email', 'role', 'is_active']) + ['password' => ''];
        $this->resetValidation();
        $this->showForm = true;
    }

    protected function prepareForSave(array $values, ?Model $model): array
    {
        if (blank($values['password'])) {
            unset($values['password']); // keep the current password
        }
        // An admin cannot lock themselves out.
        if ($model && $model->is(auth()->user())) {
            $values['role'] = 'admin';
            $values['is_active'] = true;
        }

        return $values;
    }

    public function toggle(int $id, string $attribute = 'is_active'): void
    {
        $user = User::findOrFail($id);
        $this->authorize('update', $user);
        if ($user->is(auth()->user())) {
            $this->toast('لا يمكنك تعطيل حسابك.', 'error');

            return;
        }
        $user->update(['is_active' => ! $user->is_active]);
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        return view('livewire.admin.users', ['users' => User::orderBy('name')->get()]);
    }
}
