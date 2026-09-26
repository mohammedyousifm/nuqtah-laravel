<?php

namespace App\Livewire\Admin\Concerns;

use App\Http\Requests\Admin\AdminRequest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Sortable list edited through a modal form (statistics, process steps, social links, users…).
 */
trait InlineCrud
{
    use Toasts, WithReordering;

    public bool $showForm = false;

    public ?int $editingId = null;

    public array $form = [];

    /** @return class-string<Model> */
    abstract protected function modelClass(): string;

    /** @return class-string<AdminRequest> */
    abstract protected function requestClass(): string;

    /** Initial values for a new record. */
    abstract protected function defaults(): array;

    public function mountInlineCrud(): void
    {
        $this->authorize('viewAny', $this->modelClass());
    }

    protected function reorderQuery(): Builder
    {
        return ($this->modelClass())::query();
    }

    public function create(): void
    {
        $this->authorize('create', $this->modelClass());
        $this->editingId = null;
        $this->form = $this->defaults();
        $this->resetValidation();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        $model = ($this->modelClass())::findOrFail($id);
        $this->authorize('update', $model);
        $this->editingId = $model->id;
        $this->form = array_merge($this->defaults(), $model->only(array_keys($this->defaults())));
        $this->resetValidation();
        $this->showForm = true;
    }

    public function save(): void
    {
        $model = $this->editingId ? ($this->modelClass())::findOrFail($this->editingId) : null;
        $this->authorize($model ? 'update' : 'create', $model ?? $this->modelClass());

        $request = $this->requestClass();
        $data = $this->validate($request::prefixed('form', $model), [], $request::prefixedAttributes('form'));
        $values = $this->prepareForSave(array_map(fn ($v) => $v === '' ? null : $v, $data['form']), $model);

        $model ? $model->update($values) : ($this->modelClass())::create($values);

        $this->showForm = false;
        $this->toast($model ? __('admin.saved') : __('admin.created'));
    }

    /** Hook for subclasses to adjust values (e.g. hash passwords). */
    protected function prepareForSave(array $values, ?Model $model): array
    {
        return $values;
    }

    public function toggle(int $id, string $attribute = 'is_published'): void
    {
        $model = ($this->modelClass())::findOrFail($id);
        $this->authorize('update', $model);
        abort_unless(in_array($attribute, ['is_published', 'is_active'], true), 400);
        $model->update([$attribute => ! $model->{$attribute}]);
        $this->toast(__('admin.saved'));
    }

    public function delete(int $id): void
    {
        $model = ($this->modelClass())::findOrFail($id);
        $this->authorize('delete', $model);
        $model->delete();
        $this->toast(__('admin.deleted'));
    }
}
