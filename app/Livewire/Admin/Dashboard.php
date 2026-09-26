<?php

namespace App\Livewire\Admin;

use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\PortfolioProject;
use App\Models\Post;
use App\Models\Service;
use App\Models\Testimonial;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('نظرة عامة')]
class Dashboard extends Component
{
    public function render()
    {
        $messagesByStatus = ContactMessage::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('livewire.admin.dashboard', [
            'stats' => [
                ['label' => 'المشاريع', 'value' => PortfolioProject::count(), 'sub' => PortfolioProject::published()->count().' منشور', 'icon' => 'monitor', 'route' => 'admin.portfolio.index'],
                ['label' => 'الخدمات', 'value' => Service::count(), 'sub' => Service::published()->count().' منشورة', 'icon' => 'briefcase', 'route' => 'admin.services.index'],
                ['label' => 'مقالات المدونة', 'value' => Post::count(), 'sub' => Post::visible()->count().' منشور', 'icon' => 'file', 'route' => 'admin.blog.index'],
                ['label' => 'رسائل التواصل', 'value' => $messagesByStatus->sum(), 'sub' => ($messagesByStatus['new'] ?? 0).' جديدة', 'icon' => 'inbox', 'route' => 'admin.messages'],
            ],
            'messagesThisMonth' => ContactMessage::where('created_at', '>=', now()->startOfMonth())->count(),
            'mediaCount' => Media::count(),
            'recentMessages' => ContactMessage::latest()->limit(6)->get(),
            'recentProjects' => PortfolioProject::with(['image', 'category'])->latest('updated_at')->limit(5)->get(),
            'recentTestimonials' => Testimonial::latest('updated_at')->limit(4)->get(),
            'testimonialsCount' => Testimonial::published()->count(),
        ]);
    }
}
