<?php

namespace App\Livewire\Admin\Sections;

use App\Http\Requests\Admin\SectionRequest;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\Section;
use App\Support\Icons;
use App\Support\SectionConfig;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Edits one page block (hero, about, CTA, section intros). Available fields come from SectionConfig.
 */
class Edit extends Component
{
    use Toasts, WithMediaFields;

    #[Locked]
    public string $key;

    public array $form = [];

    /** Repeatable bullet items: [uid, icon, title_ar, title_en] */
    public array $items = [];

    public function mount(string $key): void
    {
        abort_unless(SectionConfig::get($key), 404);
        $this->authorize('viewAny', Section::class);
        $this->key = $key;

        $section = Section::with('items')->firstOrCreate(['key' => $key]);
        $this->form = collect(array_keys(SectionRequest::rulesFor()))->mapWithKeys(fn ($f) => [$f => $section->{$f}])->all();
        $this->form['is_visible'] = (bool) $section->is_visible;
        $this->items = $section->items->map(fn ($i) => [
            'uid' => (string) $i->id, 'icon' => $i->icon ?: 'check-circle', 'title_ar' => $i->title_ar, 'title_en' => $i->title_en,
        ])->all();
    }

    protected function mediaFields(): array
    {
        return ['form.image_id' => false, 'form.image2_id' => false];
    }

    public function addItem(): void
    {
        $this->items[] = ['uid' => 'new-'.Str::random(6), 'icon' => 'check-circle', 'title_ar' => '', 'title_en' => ''];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    /** wire:sort handler for the items list. */
    public function sortItem(string $uid, int $position): void
    {
        $index = collect($this->items)->search(fn ($i) => $i['uid'] === $uid);
        if ($index === false) {
            return;
        }
        $item = $this->items[$index];
        array_splice($this->items, $index, 1);
        array_splice($this->items, $position, 0, [$item]);
    }

    public function save(): void
    {
        $section = Section::where('key', $this->key)->firstOrFail();
        $this->authorize('update', $section);

        $config = SectionConfig::get($this->key);
        $rules = SectionRequest::prefixed('form');
        $attributes = SectionRequest::prefixedAttributes('form');
        if (! empty($config['items'])) {
            $rules += [
                'items' => ['array', 'max:12'],
                'items.*.title_ar' => ['required', 'string', 'max:255'],
                'items.*.title_en' => ['nullable', 'string', 'max:255'],
                'items.*.icon' => ['required', Rule::in(Icons::CHOICES)],
            ];
            $attributes += ['items.*.title_ar' => 'نص العنصر (عربي)', 'items.*.title_en' => 'نص العنصر (إنجليزي)'];
        }
        $data = $this->validate($rules, [], $attributes);

        DB::transaction(function () use ($section, $data, $config) {
            $section->update(array_map(fn ($v) => $v === '' ? null : $v, $data['form']));

            if (! empty($config['items'])) {
                $keep = [];
                foreach ($this->items as $position => $item) {
                    $values = ['icon' => $item['icon'], 'title_ar' => $item['title_ar'], 'title_en' => $item['title_en'] ?: null, 'sort_order' => $position + 1];
                    $model = is_numeric($item['uid'])
                        ? tap($section->items()->findOrFail((int) $item['uid']))->update($values)
                        : $section->items()->create($values);
                    $keep[] = $model->id;
                }
                $section->items()->whereNotIn('id', $keep)->delete();
            }
        });

        $this->mount($this->key); // refresh ids of newly created items
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        $config = SectionConfig::get($this->key);

        return view('livewire.admin.sections.edit', ['config' => $config])->title($config['title']);
    }
}
