<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Support\Seo;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $faqs = Faq::published()->ordered()->where('show_on_home', true)->get();

        return view('site.home', [
            // The business itself is described sitewide by Seo::siteGraph().
            'seo' => Seo::make()->using('home')->schema(Faq::schema($faqs)),
            'statistics' => Statistic::published()->ordered()->get(),
            'services' => Service::published()->ordered()->get(),
            'steps' => ProcessStep::published()->ordered()->get(),
            'testimonials' => Testimonial::published()->ordered()->with(['avatar', 'logo'])->get(),
            'posts' => Post::visible()->latestFirst()->with(['category', 'image'])->limit(3)->get(),
            'faqs' => $faqs,
        ]);
    }
}
