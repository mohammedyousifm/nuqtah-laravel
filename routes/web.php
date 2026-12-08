<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SeoFilesController;
use App\Http\Controllers\ServiceController;
use App\Models\Page;
use App\Support\Localization;
use Illuminate\Support\Facades\Route;

require __DIR__.'/admin.php';

/*
|--------------------------------------------------------------------------
| SEO files
|--------------------------------------------------------------------------
*/
Route::get('sitemap.xml', [SeoFilesController::class, 'sitemap'])->name('sitemap');
Route::get('robots.txt', [SeoFilesController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Public website — Arabic at "/", English at "/en"
|--------------------------------------------------------------------------
*/
foreach (array_reverse(Localization::LOCALES, true) as $locale => $prefix) {
    Route::middleware(["locale:{$locale}", 'track'])->prefix($prefix)->name("{$locale}.")->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('about', [PageController::class, 'about'])->name('about');
        Route::get('contact', [PageController::class, 'contact'])->name('contact');
        Route::get('services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('services/{service}', [ServiceController::class, 'show'])->name('services.show');
        Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::get('portfolio/{project}', [PortfolioController::class, 'show'])->name('portfolio.show');
        Route::get('blog', [BlogController::class, 'index'])->name('blog.index');
        Route::get('blog/feed', [BlogController::class, 'feed'])->name('blog.feed');
        Route::get('blog/category/{category}', [BlogController::class, 'category'])->name('blog.category');
        Route::get('blog/{post}', [BlogController::class, 'show'])->name('blog.show');

        // CMS pages such as /privacy and /terms (must stay last)
        Route::get('{page}', [PageController::class, 'show'])
            ->where('page', '(?!(?:'.implode('|', Page::RESERVED_SLUGS).')$)[a-z0-9-]+')
            ->name('page');
    });
}
