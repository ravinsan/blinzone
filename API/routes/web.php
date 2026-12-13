<?php

use App\Http\Controllers\Web\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/services', [SiteController::class, 'services'])->name('services.index');
Route::get('/services/{serviceSlug}', [SiteController::class, 'serviceDetail'])->name('services.show');
Route::get('/search', [SiteController::class, 'search'])->name('search');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/faq', [SiteController::class, 'faq'])->name('faq');
Route::get('/blog', [SiteController::class, 'blog'])->name('blog');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::get('/privacy', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
Route::get('/vendor-registration', [SiteController::class, 'vendorRegistration'])->name('vendor.registration');
Route::get('/thank-you', [SiteController::class, 'thankYou'])->name('thank-you');

Route::get('/sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SiteController::class, 'robots'])->name('robots');

// Web AJAX / Form endpoints (session + CSRF protected)
Route::prefix('web')->group(function () {
    Route::get('/states', [SiteController::class, 'webStates'])->name('web.states');
    Route::get('/cities/{stateId}', [SiteController::class, 'webCities'])->whereNumber('stateId')->name('web.cities');
    Route::post('/enquiry', [SiteController::class, 'webEnquiry'])->name('web.enquiry');
    Route::post('/vendor-registration', [SiteController::class, 'webVendorRegistration'])->name('web.vendor-registration');
});
