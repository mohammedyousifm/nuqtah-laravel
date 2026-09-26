<?php

namespace App\Livewire\Admin\Concerns;

use App\Http\Requests\Admin\SeoRequest;
use App\Models\SeoMetadata;
use Illuminate\Database\Eloquent\Model;

/**
 * SEO fields ("seo.*") for forms whose model uses the HasSeo trait.
 */
trait ManagesSeo
{
    public array $seo = [];

    protected function fillSeo(?SeoMetadata $meta): void
    {
        $fields = array_keys(SeoRequest::rulesFor());
        $this->seo = collect($fields)->mapWithKeys(fn ($f) => [$f => $meta?->{$f}])->all();
        $this->seo['noindex'] = (bool) ($meta?->noindex);
        $this->seo['schema'] = $meta?->schema ? json_encode($meta->schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
    }

    protected function seoRules(): array
    {
        return SeoRequest::prefixed('seo');
    }

    protected function saveSeo(Model $model): void
    {
        $data = $this->seo;
        $data['schema'] = filled($data['schema'] ?? null) ? json_decode($data['schema'], true) : null;
        $data['noindex'] = (bool) ($data['noindex'] ?? false);
        $data = array_map(fn ($v) => $v === '' ? null : $v, $data);

        $model->seo()->updateOrCreate([], $data);
    }
}
