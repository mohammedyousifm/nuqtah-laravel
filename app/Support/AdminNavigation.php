<?php

namespace App\Support;

use App\Models\ContactMessage;

/** Sidebar structure of the dashboard. */
class AdminNavigation
{
    /** @return array<int, array{title: string, items: array<int, array{label: string, route: string, icon: string, active: string, badge?: int}>}> */
    public static function groups(): array
    {
        $user = auth()->user();
        $unread = ContactMessage::unread()->count();

        $groups = [
            ['title' => '', 'items' => [
                ['label' => 'نظرة عامة', 'route' => 'admin.dashboard', 'icon' => 'grid', 'active' => 'admin.dashboard'],
            ]],
            ['title' => 'الصفحة الرئيسية', 'items' => [
                ['label' => 'الواجهة (Hero)', 'route' => 'admin.hero', 'icon' => 'home', 'active' => 'admin.hero'],
                ['label' => 'من نحن', 'route' => 'admin.about', 'icon' => 'users', 'active' => 'admin.about'],
                ['label' => 'الإحصائيات', 'route' => 'admin.statistics', 'icon' => 'chart', 'active' => 'admin.statistics'],
                ['label' => 'كيف نعمل', 'route' => 'admin.process', 'icon' => 'list', 'active' => 'admin.process'],
                ['label' => 'نصوص الأقسام', 'route' => 'admin.sections.index', 'icon' => 'layers', 'active' => 'admin.sections.*'],
            ]],
            ['title' => 'المحتوى', 'items' => [
                ['label' => 'الخدمات', 'route' => 'admin.services.index', 'icon' => 'briefcase', 'active' => 'admin.services.*'],
                ['label' => 'الأعمال', 'route' => 'admin.portfolio.index', 'icon' => 'monitor', 'active' => 'admin.portfolio.*'],
                ['label' => 'آراء العملاء', 'route' => 'admin.testimonials.index', 'icon' => 'star', 'active' => 'admin.testimonials.*'],
                ['label' => 'المدونة', 'route' => 'admin.blog.index', 'icon' => 'edit', 'active' => 'admin.blog.*'],
                ['label' => 'الأسئلة الشائعة', 'route' => 'admin.faqs', 'icon' => 'chat', 'active' => 'admin.faqs'],
                ['label' => 'الصفحات', 'route' => 'admin.pages.index', 'icon' => 'file', 'active' => 'admin.pages.*'],
                ['label' => 'مكتبة الوسائط', 'route' => 'admin.media', 'icon' => 'image', 'active' => 'admin.media'],
            ]],
            ['title' => 'التواصل والتسويق', 'items' => [
                ['label' => 'رسائل التواصل', 'route' => 'admin.messages', 'icon' => 'inbox', 'active' => 'admin.messages', 'badge' => $unread],
                ['label' => 'تحسين محركات البحث', 'route' => 'admin.seo', 'icon' => 'search', 'active' => 'admin.seo'],
                ['label' => 'التواصل الاجتماعي', 'route' => 'admin.social', 'icon' => 'share', 'active' => 'admin.social'],
            ]],
        ];

        if ($user?->isAdmin()) {
            $groups[] = ['title' => 'النظام', 'items' => [
                ['label' => 'إعدادات الموقع', 'route' => 'admin.settings', 'icon' => 'settings', 'active' => 'admin.settings'],
                ['label' => 'المستخدمون', 'route' => 'admin.users', 'icon' => 'lock', 'active' => 'admin.users'],
            ]];
        }

        return $groups;
    }
}
