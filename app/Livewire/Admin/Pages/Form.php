<?php

namespace App\Livewire\Admin\Pages;

use App\Http\Requests\Admin\PageRequest;
use App\Livewire\Admin\Concerns\ManagesSeo;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\Page;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Form extends Component
{
    use ManagesSeo, Toasts, WithMediaFields;

    public ?Page $page = null;

    public array $form = [];

    public function mount(?Page $page = null): void
    {
        $this->page = $page?->exists ? $page->load('seo') : null;
        $this->authorize($this->page ? 'update' : 'create', $this->page ?? Page::class);

        $fields = array_keys(PageRequest::rulesFor());
        $this->form = collect($fields)->mapWithKeys(fn ($f) => [$f => $this->page?->{$f}])->all();
        $this->form['is_published'] = $this->page?->is_published ?? true;
        $this->form['show_in_footer'] = (bool) $this->page?->show_in_footer;
        $this->fillSeo($this->page?->seo);
    }

    protected function mediaFields(): array
    {
        return ['seo.og_image_id' => false];
    }

    public function save(): void
    {
        $this->authorize($this->page ? 'update' : 'create', $this->page ?? Page::class);
        $this->form['slug'] = Str::slug((string) ($this->form['slug'] ?: $this->form['title_en'])) ?: $this->form['slug'];

        $data = $this->validate(PageRequest::prefixed('form', $this->page) + $this->seoRules(), [], PageRequest::prefixedAttributes('form'));
        $values = array_map(fn ($v) => $v === '' ? null : $v, $data['form']);

        $isNew = ! $this->page;
        $page = DB::transaction(function () use ($values) {
            $page = $this->page ? tap($this->page)->update($values) : Page::create($values);
            $this->saveSeo($page);

            return $page;
        });

        if ($isNew) {
            $this->flashToast(__('admin.created'));
            $this->redirectRoute('admin.pages.edit', $page->id, navigate: true);

            return;
        }
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        return view('livewire.admin.pages.form')->title($this->page ? 'تعديل صفحة' : 'صفحة جديدة');
    }
}
