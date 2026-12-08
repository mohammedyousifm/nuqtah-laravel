<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\PageVisit;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('نظرة عامة')]
class Dashboard extends Component
{
    public function render()
    {
        $messagesByStatus = ContactMessage::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $dailyVisits = PageVisit::human()
            ->period(30)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $topPages = PageVisit::human()
            ->period(30)
            ->selectRaw('url, COUNT(*) as total')
            ->groupBy('url')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'url');

        $topReferrers = PageVisit::human()
            ->period(30)
            ->whereNotNull('referrer_host')
            ->selectRaw('referrer_host, COUNT(*) as total')
            ->groupBy('referrer_host')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('total', 'referrer_host');

        $deviceBreakdown = PageVisit::human()
            ->period(30)
            ->selectRaw('device, COUNT(*) as total')
            ->groupBy('device')
            ->pluck('total', 'device');

        $browserBreakdown = PageVisit::human()
            ->period(30)
            ->selectRaw('browser, COUNT(*) as total')
            ->groupBy('browser')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'browser');

        return view('livewire.admin.dashboard', [
            'stats' => [
                ['label' => 'الزيارات اليوم', 'value' => PageVisit::human()->today()->count(), 'sub' => 'زائر', 'icon' => 'eye', 'route' => 'admin.dashboard'],
                ['label' => 'هذا الأسبوع', 'value' => PageVisit::human()->period(7)->count(), 'sub' => 'زيارة', 'icon' => 'chart', 'route' => 'admin.dashboard'],
                ['label' => 'هذا الشهر', 'value' => PageVisit::human()->period(30)->count(), 'sub' => 'زيارة', 'icon' => 'globe', 'route' => 'admin.dashboard'],
                ['label' => 'المشاريع', 'value' => PortfolioProject::count(), 'sub' => PortfolioProject::published()->count().' منشور', 'icon' => 'monitor', 'route' => 'admin.portfolio.index'],
                ['label' => 'مقالات المدونة', 'value' => Post::count(), 'sub' => Post::visible()->count().' منشور', 'icon' => 'file', 'route' => 'admin.blog.index'],
                ['label' => 'رسائل التواصل', 'value' => $messagesByStatus->sum(), 'sub' => ($messagesByStatus['new'] ?? 0).' جديدة', 'icon' => 'inbox', 'route' => 'admin.messages'],
            ],
            'dailyVisits' => $dailyVisits,
            'topPages' => $topPages,
            'topReferrers' => $topReferrers,
            'deviceBreakdown' => $deviceBreakdown,
            'browserBreakdown' => $browserBreakdown,
            'messagesThisMonth' => ContactMessage::where('created_at', '>=', now()->startOfMonth())->count(),
            'mediaCount' => Media::count(),
            'recentMessages' => ContactMessage::latest()->limit(6)->get(),
            'recentProjects' => PortfolioProject::with(['image', 'category'])->latest('updated_at')->limit(5)->get(),
            'recentTestimonials' => Testimonial::latest('updated_at')->limit(4)->get(),
            'testimonialsCount' => Testimonial::published()->count(),
        ]);
    }
}
