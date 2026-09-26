<?php

namespace App\Livewire\Admin\Concerns;

trait Toasts
{
    /** Show a toast on the current page. */
    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('notify', message: $message, type: $type);
    }

    /** Show a toast on the next page (after a redirect). */
    protected function flashToast(string $message, string $type = 'success'): void
    {
        session()->flash('notify', ['message' => $message, 'type' => $type]);
    }
}
