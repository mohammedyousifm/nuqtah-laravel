<?php

namespace App\Livewire\Admin\Blog;

use App\Http\Requests\Admin\PostRequest;
use App\Livewire\Admin\Concerns\ManagesSeo;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\BlogCategory;
use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;

class Form extends Component
{
    use ManagesSeo, Toasts, WithMediaFields;

    public ?Post $post = null;

    public array $form = [];

    /** Which language the body preview shows. */
    public string $previewLang = '';

    public function mount(?Post $post = null): void
    {
        $this->post = $post?->exists ? $post->load('seo') : null;
        $this->authorize($this->post ? 'update' : 'create', $this->post ?? Post::class);

        $fields = array_keys(PostRequest::rulesFor());
        $this->form = collect($fields)->mapWithKeys(fn ($f) => [$f => $this->post?->{$f}])->all();
        $this->form['published_at'] = ($this->post?->published_at ?? now())->timezone(settings()->get('timezone', 'Asia/Riyadh'))->format('Y-m-d\TH:i');
        $this->form['is_published'] = $this->post?->is_published ?? true;
        $this->form['is_featured'] = (bool) $this->post?->is_featured;
        $this->fillSeo($this->post?->seo);
    }

    protected function mediaFields(): array
    {
        return ['form.image_id' => false, 'seo.og_image_id' => false];
    }

    public function updatedForm(mixed $value, string $key): void
    {
        if ($key === 'title_en' && ! $this->post && blank($this->form['slug'])) {
            $this->form['slug'] = Str::slug((string) $value);
        }
    }

    public function preview(string $lang): void
    {
        $this->previewLang = $this->previewLang === $lang ? '' : $lang;
    }

    public function save(): void
    {
        $this->authorize($this->post ? 'update' : 'create', $this->post ?? Post::class);
        $this->form['slug'] = Str::slug((string) ($this->form['slug'] ?: $this->form['title_en'])) ?: $this->form['slug'];

        $data = $this->validate(PostRequest::prefixed('form', $this->post) + $this->seoRules(), [], PostRequest::prefixedAttributes('form') + [
            'form.body_ar' => 'نص المقال (عربي)', 'form.excerpt_ar' => 'المقتطف (عربي)', 'form.blog_category_id' => 'التصنيف',
        ]);

        $values = array_map(fn ($v) => $v === '' ? null : $v, $data['form']);
        // The date is entered in the site's timezone; store it in UTC.
        $values['published_at'] = $values['published_at']
            ? \Illuminate\Support\Carbon::parse($values['published_at'], settings()->get('timezone', 'Asia/Riyadh'))->utc()
            : now();

        $isNew = ! $this->post;
        $post = DB::transaction(function () use ($values, $isNew) {
            $post = $isNew ? Post::create($values + ['author_id' => auth()->id()]) : tap($this->post)->update($values);
            $this->saveSeo($post);

            return $post;
        });

        if ($isNew) {
            $this->flashToast(__('admin.created'));
            $this->redirectRoute('admin.blog.edit', $post->id, navigate: true);

            return;
        }
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        return view('livewire.admin.blog.form', [
            'categories' => BlogCategory::ordered()->get(),
        ])->title($this->post ? 'تعديل مقال' : 'مقال جديد');
    }
}
