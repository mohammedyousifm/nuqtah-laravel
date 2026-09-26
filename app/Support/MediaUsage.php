<?php

namespace App\Support;

use App\Models\Media;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\DB;

/**
 * Finds where a media item is referenced, so images in use cannot be deleted by accident.
 */
class MediaUsage
{
    /** table => [columns, human label] */
    protected const REFERENCES = [
        'sections' => [['image_id', 'image2_id'], 'أقسام الصفحة'],
        'services' => [['image_id'], 'الخدمات'],
        'portfolio_projects' => [['image_id'], 'الأعمال'],
        'portfolio_project_media' => [['media_id'], 'معرض صور الأعمال'],
        'testimonials' => [['avatar_id', 'logo_id'], 'آراء العملاء'],
        'process_steps' => [['image_id'], 'خطوات العمل'],
        'posts' => [['image_id'], 'المدونة'],
        'seo_metadata' => [['og_image_id'], 'إعدادات SEO'],
    ];

    /** @return array<int, string> labels of the places using this media */
    public static function for(Media $media): array
    {
        $used = [];
        foreach (self::REFERENCES as $table => [$columns, $label]) {
            $exists = DB::table($table)->where(function ($q) use ($columns, $media) {
                foreach ($columns as $column) {
                    $q->orWhere($column, $media->id);
                }
            })->exists();
            if ($exists) {
                $used[] = $label;
            }
        }

        if (SiteSetting::whereIn('key', ['logo_id', 'favicon_id', 'og_image_id'])->where('value', (string) $media->id)->exists()) {
            $used[] = 'إعدادات الموقع';
        }

        return $used;
    }
}
