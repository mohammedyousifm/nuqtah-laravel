<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    private const BOT_PATTERNS = '/bot|crawl|spider|slurp|facebook|twitter|whatsapp|telegram|lighthouse|pingdom|uptimerobot|semrush|ahrefs|mj12bot|yandex|baidu|bytespider/i';

    private const SKIP_PATHS = [
        'admin', 'livewire', '_debugbar', 'favicon.ico',
        'sitemap.xml', 'robots.txt', 'build/', 'storage/',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || $response->getStatusCode() >= 400) {
            return $response;
        }

        $path = $request->path();
        foreach (self::SKIP_PATHS as $skip) {
            if (str_starts_with($path, $skip)) {
                return $response;
            }
        }

        $ua = (string) $request->userAgent();
        $isBot = (bool) preg_match(self::BOT_PATTERNS, $ua);

        $referrer = $request->headers->get('referer');
        $referrerHost = null;
        if ($referrer) {
            $parsed = parse_url($referrer, PHP_URL_HOST);
            if ($parsed && $parsed !== $request->getHost()) {
                $referrerHost = preg_replace('/^www\./', '', $parsed);
            } else {
                $referrer = null;
            }
        }

        PageVisit::create([
            'url' => '/'.ltrim($path, '/'),
            'referrer' => $referrer ? mb_substr($referrer, 0, 500) : null,
            'referrer_host' => $referrerHost,
            'device' => self::detectDevice($ua),
            'browser' => self::detectBrowser($ua),
            'ip_hash' => hash('sha256', $request->ip().'|nuqtah-salt'),
            'is_bot' => $isBot,
        ]);

        return $response;
    }

    private static function detectDevice(string $ua): string
    {
        if (preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/mobile|iphone|ipod|android.*mobile|opera mini|opera mobi|windows phone/i', $ua)) {
            return 'mobile';
        }

        return 'desktop';
    }

    private static function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') && ! str_contains($ua, 'Chromium') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') && ! str_contains($ua, 'Chrome') => 'Safari',
            default => 'Other',
        };
    }
}
