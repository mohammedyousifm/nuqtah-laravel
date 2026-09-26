<?php

namespace App\Livewire\Admin;

use App\Livewire\Admin\Concerns\ManagesSeo;
use App\Livewire\Admin\Concerns\Toasts;
use App\Livewire\Admin\Concerns\WithMediaFields;
use App\Models\Page;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\SeoMetadata;
use App\Models\Service;
use App\Support\SeoAudit;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('تحسين محركات البحث')]
class SeoManager extends Component
{
    use ManagesSeo, Toasts, WithMediaFields;

    public const ROUTE_LABELS = [
        'home' => ['الصفحة الرئيسية', 'home'],
        'about' => ['من نحن', 'about'],
        'services' => ['صفحة الخدمات', 'services.index'],
        'portfolio' => ['صفحة الأعمال', 'portfolio.index'],
        'blog' => ['المدونة', 'blog.index'],
        'contact' => ['تواصل معنا', 'contact'],
    ];

    #[Locked]
    public ?string $editing = null;

    public bool $showForm = false;

    public function mount(): void
    {
        $this->authorize('viewAny', SeoMetadata::class);
    }

    protected function mediaFields(): array
    {
        return ['seo.og_image_id' => false];
    }

    public function edit(string $key): void
    {
        abort_unless(array_key_exists($key, self::ROUTE_LABELS), 404);
        $this->editing = $key;
        $this->fillSeo(SeoMetadata::where('route_key', $key)->first());
        $this->resetValidation();
        $this->showForm = true;
    }

    public function save(): void
    {
        $meta = SeoMetadata::firstOrNew(['route_key' => $this->editing]);
        $this->authorize('update', $meta);
        $this->validate($this->seoRules(), [], ['seo.schema' => 'بيانات Schema', 'seo.canonical_url' => 'الرابط الأساسي']);

        $data = $this->seo;
        $data['schema'] = filled($data['schema'] ?? null) ? json_decode($data['schema'], true) : null;
        $data['noindex'] = (bool) ($data['noindex'] ?? false);
        $meta->fill(array_map(fn ($v) => $v === '' ? null : $v, $data))->save();

        $this->showForm = false;
        $this->toast(__('admin.saved'));
    }

    public function render()
    {
        $withSeo = fn ($q) => $q->with('seo')->orderBy('sort_order');

        return view('livewire.admin.seo-manager', [
            'routes' => SeoMetadata::whereIn('route_key', array_keys(self::ROUTE_LABELS))->get()->keyBy('route_key'),
            'services' => $withSeo(Service::query())->get(['id', 'slug', 'title_ar', 'short_ar', 'sort_order']),
            'projects' => $withSeo(PortfolioProject::query())->get(['id', 'slug', 'name_ar', 'short_ar', 'sort_order']),
            'pages' => $withSeo(Page::query())->get(['id', 'slug', 'title_ar', 'sort_order']),
            'posts' => Post::with('seo')->latestFirst()->get(['id', 'slug', 'title_ar', 'excerpt_ar']),
            'issues' => SeoAudit::run(),
        ]);
    }
}
