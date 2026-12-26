<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/service-details', [PageController::class, 'serviceDetails'])->name('service.details');
Route::get('/work', [PageController::class, 'work'])->name('work');
Route::get('/work/{slug}', [PageController::class, 'project'])->name('work.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/influencer-marketing', [PageController::class, 'influencer'])->name('influencer');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('contact.store');

Route::post('/subscribe', [ContactController::class, 'subscribe'])
    ->middleware('throttle:8,1')
    ->name('subscribe');

/* ---- Case studies ---- */
Route::prefix('case-study')->name('case.')->group(function () {
    Route::get('/seo', [PageController::class, 'caseSeo'])->name('seo');
    Route::get('/web-development', [PageController::class, 'caseWeb'])->name('web');
    Route::get('/app-development', [PageController::class, 'caseApp'])->name('app');
    Route::get('/branding', [PageController::class, 'caseBranding'])->name('branding');
    Route::get('/graphic-design', [PageController::class, 'caseGraphic'])->name('graphic');
    Route::get('/performance-marketing', [PageController::class, 'casePerformance'])->name('performance');
    Route::get('/video-editing', [PageController::class, 'caseVideo'])->name('video');
    Route::get('/social-media-management', [PageController::class, 'caseSocial'])->name('social');
});

/* ---- Blog ---- */
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/feed', [BlogController::class, 'feed'])->name('blog.feed');
Route::get('/blog/category/{category:slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{tag:slug}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

/* ---- SEO endpoints ---- */
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Super admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.attempt');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics.json', [DashboardController::class, 'analytics'])->name('analytics');

        /* Blog
           Post and Category resolve by slug on the public site, so the admin
           routes bind explicitly by id to keep panel URLs stable and numeric. */
        Route::get('/posts/slug-check', [AdminPostController::class, 'slugCheck'])->name('posts.slug-check');
        Route::get('/posts', [AdminPostController::class, 'index'])->name('posts.index');
        Route::patch('/posts/bulk', [AdminPostController::class, 'bulk'])->name('posts.bulk');
        Route::get('/posts/create', [AdminPostController::class, 'create'])->name('posts.create');
        Route::post('/posts', [AdminPostController::class, 'store'])->name('posts.store');
        Route::get('/posts/{post:id}/edit', [AdminPostController::class, 'edit'])->name('posts.edit');
        Route::put('/posts/{post:id}', [AdminPostController::class, 'update'])->name('posts.update');
        Route::delete('/posts/{post:id}', [AdminPostController::class, 'destroy'])->name('posts.destroy');
        Route::patch('/posts/{post:id}/toggle-status', [AdminPostController::class, 'toggleStatus'])->name('posts.toggle-status');
        Route::patch('/posts/{post:id}/restore', [AdminPostController::class, 'restore'])
            ->withTrashed()
            ->name('posts.restore');

        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category:id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category:id}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category:id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        /* SEO — the literal /seo/settings routes must be declared before the
           {seoPage} wildcard, otherwise "settings" is treated as a page id. */
        Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
        Route::get('/seo/settings', [SeoController::class, 'globals'])->name('seo.globals');
        Route::put('/seo/settings', [SeoController::class, 'updateGlobals'])->name('seo.globals.update');
        Route::get('/seo/{seoPage:id}/edit', [SeoController::class, 'edit'])->name('seo.edit');
        Route::put('/seo/{seoPage:id}', [SeoController::class, 'update'])->name('seo.update');

        /* Leads */
        Route::get('/contacts', [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/export', [AdminContactController::class, 'export'])->name('contacts.export');
        Route::get('/contacts/{contact}', [AdminContactController::class, 'show'])->name('contacts.show');
        Route::patch('/contacts/{contact}', [AdminContactController::class, 'update'])->name('contacts.update');
        Route::delete('/contacts/{contact}', [AdminContactController::class, 'destroy'])->name('contacts.destroy');

        Route::get('/subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('/subscribers/export', [SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('/subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');

        /* Site settings */
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

        /* Team */
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/profile', [UserController::class, 'profile'])->name('profile');
        Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

        /* Editor image uploads */
        Route::post('/media', [MediaController::class, 'store'])->name('media.store');
    });
});
