<?php

namespace App\Support;

/**
 * Main navigation shared by the header, the mobile menu and the footer.
 */
class Navigation
{
    /** @return array<int, array{key: string, label: string, url: string, active: bool, external: bool}> */
    public static function main(): array
    {
        $onHome = request()->routeIs('*.home');
        $home = $onHome ? '' : lroute('home');

        $items = [
            ['home', lroute('home'), request()->routeIs('*.home')],
            ['about', lroute('about'), request()->routeIs('*.about')],
            ['services', lroute('services.index'), request()->routeIs('*.services.*')],
            ['process', $home.'#process', false],
            ['work', lroute('portfolio.index'), request()->routeIs('*.portfolio.*')],
            ['testimonials', $home.'#testimonials', false],
            ['blog', lroute('blog.index'), request()->routeIs('*.blog.*')],
            ['contact', lroute('contact'), request()->routeIs('*.contact')],
        ];

        return collect($items)
            ->map(fn ($item) => [
                'key' => $item[0],
                'label' => __("site.nav.{$item[0]}"),
                'url' => $item[1],
                'active' => $item[2],
                'external' => false,
            ])
            ->values()
            ->all();
    }
}
