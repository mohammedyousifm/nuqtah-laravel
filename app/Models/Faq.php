<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

#[Fillable(['service_id', 'question_ar', 'question_en', 'answer_ar', 'answer_en', 'show_on_home', 'is_published', 'sort_order'])]
class Faq extends Model
{
    use HasTranslations, Publishable;

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_published' => 'boolean'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** schema.org FAQPage for a list of questions (Google FAQ rich results). */
    public static function schema(Collection $faqs): ?array
    {
        if ($faqs->isEmpty()) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn (self $faq) => [
                '@type' => 'Question',
                'name' => $faq->tr('question'),
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags(rich_text($faq->tr('answer')))],
            ])->values()->all(),
        ];
    }
}
