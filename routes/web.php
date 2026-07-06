<?php

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\VehicleController;
use App\Http\Controllers\Frontend\TourController;
use App\Http\Controllers\Frontend\RoutePageController;
use App\Http\Controllers\Frontend\SpaController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\GalleryController;
use App\Http\Controllers\Api\ExchangeRateController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\Admin\TourController as AdminTourController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\RouteController as AdminRouteController;
use App\Http\Controllers\Admin\SpaController as AdminSpaController;
use Illuminate\Support\Facades\Route;

// ======================================
// API Route for Exchange Rates
// ======================================
Route::get('/api/exchange-rates', [ExchangeRateController::class, 'index'])->name('api.exchange-rates');

// ======================================
// ADMIN ROUTES
// ======================================
Route::prefix('admin')->name('admin.')->group(function () {
    // Auth
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Vehicles
        Route::resource('vehicles', AdminVehicleController::class);
        Route::resource('tours', AdminTourController::class);
        Route::resource('routes', AdminRouteController::class);
        Route::resource('spa', AdminSpaController::class);
        Route::resource('blog', AdminBlogController::class);
        Route::resource('gallery', AdminGalleryController::class);
        Route::resource('testimonials', TestimonialController::class);
        Route::resource('faqs', FaqController::class);

        // Messages
        Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
        Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
        Route::patch('messages/{message}/read', [ContactMessageController::class, 'markRead'])->name('messages.read');
        Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');

        // Settings & SEO
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
        Route::post('seo', [SeoController::class, 'update'])->name('seo.update');
    });
});

// ======================================
// FRONTEND ROUTES — Vietnamese (default)
// ======================================
Route::middleware(['set.locale'])->group(function () {
    // Root redirects to /vi but serves Vietnamese by default
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/xe', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/xe/{vehicle:slug}', [VehicleController::class, 'show'])->name('vehicles.show');
    Route::get('/tour', [TourController::class, 'index'])->name('tours.index');
    Route::get('/tour/{tour:slug}', [TourController::class, 'show'])->name('tours.show');
    Route::get('/tuyen-xe/{route:slug}', [RoutePageController::class, 'show'])->name('routes.show');
    Route::get('/spa', [SpaController::class, 'index'])->name('spa.index');
    // Route::get('/thu-vien', [GalleryController::class, 'index'])->name('gallery.index');
    // Route::get('/tin-tuc', [BlogController::class, 'index'])->name('blog.index');
    // Route::get('/tin-tuc/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
    Route::get('/lien-he', [ContactController::class, 'index'])->name('contact.index');
    Route::post('/lien-he', [ContactController::class, 'store'])->name('contact.store');

    // Sitemap
    // Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
    // Route::get('/robots.txt', [\App\Http\Controllers\RobotsController::class, 'index'])->name('robots');
});

// ======================================
// FRONTEND ROUTES — Localized Prefixes
// ======================================
$locales = ['en', 'ko', 'ja', 'zh-cn', 'zh-tw'];

foreach ($locales as $locale) {
    Route::prefix($locale)->name("{$locale}.")->middleware(['set.locale'])->group(function () use ($locale) {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/xe', [VehicleController::class, 'index'])->name('vehicles.index');
        Route::get('/xe/{vehicle:slug}', [VehicleController::class, 'show'])->name('vehicles.show');
        Route::get('/tour', [TourController::class, 'index'])->name('tours.index');
        Route::get('/tour/{tour:slug}', [TourController::class, 'show'])->name('tours.show');
        Route::get('/tuyen-xe/{route:slug}', [RoutePageController::class, 'show'])->name('routes.show');
        Route::get('/spa', [SpaController::class, 'index'])->name('spa.index');
        // Route::get('/thu-vien', [GalleryController::class, 'index'])->name('gallery.index');
        // Route::get('/tin-tuc', [BlogController::class, 'index'])->name('blog.index');
        // Route::get('/tin-tuc/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
        Route::get('/lien-he', [ContactController::class, 'index'])->name('contact.index');
        Route::post('/lien-he', [ContactController::class, 'store'])->name('contact.store');
    });
}
