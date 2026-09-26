<?php

namespace App\Livewire\Admin\Portfolio;

use App\Http\Requests\Admin\PortfolioProjectRequest;
use App\Livewire\Admin\Concerns\ManagesSeo;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\Media;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Form extends Component
{
    use ManagesSeo, Toasts, WithMediaFields;

    public ?PortfolioProject $project = null;

    public array $form = [];

    /** Ordered media ids of the gallery. */
    public array $gallery = [];

    public function mount(?PortfolioProject $project = null): void
    {
        $this->project = $project?->exists ? $project->load(['seo', 'gallery']) : null;
        $this->authorize($this->project ? 'update' : 'create', $this->project ?? PortfolioProject::class);

        $fields = array_keys(PortfolioProjectRequest::rulesFor());
        $this->form = collect($fields)->mapWithKeys(fn ($f) => [$f => $this->project?->{$f}])->all();
        $this->form['technologies'] = implode(', ', $this->project?->technologies ?? []);
        $this->form['published_at'] = $this->project?->published_at?->format('Y-m-d\TH:i');
        $this->form['is_published'] = $this->project?->is_published ?? true;
        $this->form['is_featured'] = (bool) $this->project?->is_featured;
        $this->gallery = $this->project?->gallery->pluck('id')->all() ?? [];
        $this->fillSeo($this->project?->seo);
    }

    protected function mediaFields(): array
    {
        return ['form.image_id' => false, 'gallery' => true, 'seo.og_image_id' => false];
    }

    public function updatedForm(mixed $value, string $key): void
    {
        if ($key === 'name_en' && ! $this->project && blank($this->form['slug'])) {
            $this->form['slug'] = Str::slug((string) $value);
        }
    }

    public function removeFromGallery(int $id): void
    {
        $this->gallery = array_values(array_diff($this->gallery, [$id]));
    }

    public function sortGallery(int|string $id, int $position): void
    {
        $ids = array_values(array_diff($this->gallery, [(int) $id]));
        array_splice($ids, $position, 0, [(int) $id]);
        $this->gallery = $ids;
    }

    public function save(): void
    {
        $this->authorize($this->project ? 'update' : 'create', $this->project ?? PortfolioProject::class);
        $this->form['slug'] = Str::slug((string) ($this->form['slug'] ?: $this->form['name_en'])) ?: $this->form['slug'];

        $data = $this->validate(
            PortfolioProjectRequest::prefixed('form', $this->project) + $this->seoRules() + ['gallery' => ['array', 'max:30'], 'gallery.*' => ['integer', 'exists:media,id']],
            [],
            PortfolioProjectRequest::prefixedAttributes('form')
        );

        $values = array_map(fn ($v) => $v === '' ? null : $v, $data['form']);
        $values['technologies'] = collect(explode(',', (string) $values['technologies']))->map(fn ($t) => trim($t))->filter()->values()->all() ?: null;
        $values['published_at'] = $values['published_at'] ?: ($this->project?->published_at ?? now());

        $isNew = ! $this->project;
        $project = DB::transaction(function () use ($values) {
            $project = $this->project ? tap($this->project)->update($values) : PortfolioProject::create($values);
            $project->gallery()->sync(collect($this->gallery)->mapWithKeys(fn ($id, $i) => [$id => ['sort_order' => $i + 1]])->all());
            $this->saveSeo($project);

            return $project;
        });

        if ($isNew) {
            $this->flashToast(__('admin.created'));
            $this->redirectRoute('admin.portfolio.edit', $project->id, navigate: true);

            return;
        }
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        return view('livewire.admin.portfolio.form', [
            'categories' => PortfolioCategory::ordered()->get(),
            'services' => Service::ordered()->get(['id', 'title_ar']),
            'galleryMedia' => Media::whereKey($this->gallery)->get()->sortBy(fn ($m) => array_search($m->id, $this->gallery))->values(),
        ])->title($this->project ? 'تعديل مشروع' : 'مشروع جديد');
    }
}
