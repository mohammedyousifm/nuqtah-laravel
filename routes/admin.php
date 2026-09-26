<?php

use App\Http\Controllers\Admin\AuthController;
use App\Livewire\Admin;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('noindex')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:admin-login')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

        Route::get('/', Admin\Dashboard::class)->name('dashboard');
        Route::get('hero', Admin\Sections\Edit::class)->defaults('key', 'hero')->name('hero');
        Route::get('about', Admin\Sections\Edit::class)->defaults('key', 'about')->name('about');
        Route::get('sections', Admin\Sections\Index::class)->name('sections.index');
        Route::get('sections/{key}', Admin\Sections\Edit::class)->name('sections.edit');

        Route::get('services', Admin\Services\Index::class)->name('services.index');
        Route::get('services/create', Admin\Services\Form::class)->name('services.create');
        Route::get('services/{service:id}/edit', Admin\Services\Form::class)->name('services.edit');

        Route::get('portfolio', Admin\Portfolio\Index::class)->name('portfolio.index');
        Route::get('portfolio/categories', Admin\Portfolio\Categories::class)->name('portfolio.categories');
        Route::get('portfolio/create', Admin\Portfolio\Form::class)->name('portfolio.create');
        Route::get('portfolio/{project:id}/edit', Admin\Portfolio\Form::class)->name('portfolio.edit');

        Route::get('testimonials', Admin\Testimonials\Index::class)->name('testimonials.index');
        Route::get('testimonials/create', Admin\Testimonials\Form::class)->name('testimonials.create');
        Route::get('testimonials/{testimonial:id}/edit', Admin\Testimonials\Form::class)->name('testimonials.edit');

        Route::get('process', Admin\ProcessSteps::class)->name('process');
        Route::get('faqs', Admin\Faqs::class)->name('faqs');
        Route::get('statistics', Admin\Statistics::class)->name('statistics');

        Route::get('blog', Admin\Blog\Index::class)->name('blog.index');
        Route::get('blog/categories', Admin\Blog\Categories::class)->name('blog.categories');
        Route::get('blog/create', Admin\Blog\Form::class)->name('blog.create');
        Route::get('blog/{post:id}/edit', Admin\Blog\Form::class)->name('blog.edit');

        Route::get('pages', Admin\Pages\Index::class)->name('pages.index');
        Route::get('pages/create', Admin\Pages\Form::class)->name('pages.create');
        Route::get('pages/{page:id}/edit', Admin\Pages\Form::class)->name('pages.edit');

        Route::get('seo', Admin\SeoManager::class)->name('seo');
        Route::get('media', Admin\MediaLibrary::class)->name('media');
        Route::get('messages', Admin\Messages::class)->name('messages');
        Route::get('social', Admin\SocialLinks::class)->name('social');
        Route::get('settings', Admin\Settings::class)->name('settings');
        Route::get('users', Admin\Users::class)->name('users');
    });
});
