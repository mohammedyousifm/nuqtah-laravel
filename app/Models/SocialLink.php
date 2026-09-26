<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['platform', 'label', 'url', 'is_active', 'sort_order'])]
class SocialLink extends Model
{
    use Publishable;

    /** platform => [display name, sprite icon] */
    public const PLATFORMS = [
        'instagram' => ['Instagram', 'instagram'],
        'facebook' => ['Facebook', 'facebook'],
        'tiktok' => ['TikTok', 'tiktok'],
        'whatsapp' => ['WhatsApp', 'whatsapp'],
        'x' => ['X', 'x'],
        'linkedin' => ['LinkedIn', 'linkedin'],
        'youtube' => ['YouTube', 'youtube'],
        'snapchat' => ['Snapchat', 'snapchat'],
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function name(): string
    {
        return self::PLATFORMS[$this->platform][0] ?? ucfirst($this->platform);
    }

    public function icon(): string
    {
        return self::PLATFORMS[$this->platform][1] ?? 'globe';
    }
}
