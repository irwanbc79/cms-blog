<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\PublicPageCache;
use App\Services\SiteResolver;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
|--------------------------------------------------------------------------
| Public Blog Routes (Multi-Site)
|--------------------------------------------------------------------------
|
| These routes serve the public blog frontend for all sites.
| Each site is detected automatically by domain name via SiteResolver.
|
| Examples:
|   m2b.co.id/blog        → Blog index for M2B
|   m2b.co.id/blog/slug   → Article detail for M2B
|   gma-world.id/blog     → Blog index for GMA World
|
*/

/**
 * Halaman GET publik tanpa session: HTML-nya boleh di-cache CDN
 * (lihat App\Http\Middleware\PublicPageCache).
 *
 * Ketiga middleware dilepas karena semuanya menulis cookie/session:
 *  - StartSession   → Set-Cookie session di setiap response,
 *  - ShareErrorsFromSession → butuh session milik request,
 *  - ValidateCsrfToken → menambah cookie XSRF-TOKEN di setiap GET.
 * Semuanya tidak relevan untuk GET publik yang tidak punya input pengguna.
 *
 * Konsekuensi yang WAJIB dijaga: route di bawah ini tidak boleh bergantung
 * pada session — tidak ada @csrf, tidak ada flash message, dan error validasi
 * server tidak dirender (form mengandalkan validasi HTML5). Token CSRF form
 * komentar diambil dari GET /blog/csrf-token yang tetap memakai session.
 */
$anonymousPage = fn ($route) => $route
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
    ])
    ->middleware(PublicPageCache::class);

Route::prefix('blog')->group(function () use ($anonymousPage) {
    $anonymousPage(Route::get('/', [BlogController::class, 'index']))->name('blog.index');
    $anonymousPage(Route::get('/sitemap.xml', [SitemapController::class, 'index']));
    $anonymousPage(Route::get('/feed.xml', [FeedController::class, 'index']));
    // ads.txt mirror for subdirectory mode (e.g. dira.co.id/blog/ads.txt)
    $anonymousPage(Route::get('/ads.txt', function () {
        $site = app(SiteResolver::class)->resolve();
        $content = $site?->ads_txt_content
            ?: 'google.com, pub-5616961797801657, DIRECT, f08c47fec0942fa0';

        return response($content, 200, ['Content-Type' => 'text/plain']);
    }));
    $anonymousPage(Route::get('/privacy-policy', [BlogController::class, 'privacyPolicy']))->name('blog.privacy');
    $anonymousPage(Route::get('/terms-of-service', [BlogController::class, 'termsOfService']))->name('blog.terms');
    $anonymousPage(Route::get('/about', [BlogController::class, 'aboutEditorial']))->name('blog.about');
    $anonymousPage(Route::get('/kalkulator-bea-masuk', [BlogController::class, 'kalkulatorBeaMasuk']))->name('blog.kalkulator');
    $anonymousPage(Route::get('/kalkulator-ekspor-umkm', [BlogController::class, 'kalkulatorEkspor']))->name('blog.kalkulator.ekspor');
    $anonymousPage(Route::get('/kalkulator-roi-erp', [BlogController::class, 'kalkulatorRoiErp']))->name('blog.kalkulator.erp');
    $anonymousPage(Route::get('/kalkulator-risiko-buyer', [BlogController::class, 'kalkulatorRisikoBuyer']))->name('blog.kalkulator.buyer');
    // Token CSRF untuk form komentar di halaman artikel yang di-cache CDN.
    // Route ini SENGAJA tanpa $anonymousPage supaya tetap punya session.
    Route::get('/csrf-token', [BlogController::class, 'csrfToken'])->name('blog.csrf-token');
    $anonymousPage(Route::get('/{slug}', [BlogController::class, 'show']))->name('blog.show');
    Route::post('/{slug}/comments', [BlogController::class, 'storeComment'])
        ->middleware('throttle:5,1')
        ->name('blog.comments.store');
});

// Sitemap & RSS Feed (root level for CMS)
$anonymousPage(Route::get('/sitemap.xml', [SitemapController::class, 'index']))->name('sitemap');
$anonymousPage(Route::get('/feed.xml', [FeedController::class, 'index']))->name('feed');

// ads.txt for AdSense verification (auto-served per site)
$anonymousPage(Route::get('/ads.txt', function () {
    $site = app(SiteResolver::class)->resolve();
    $content = $site?->ads_txt_content
        ?: 'google.com, pub-5616961797801657, DIRECT, f08c47fec0942fa0';

    return response($content, 200, ['Content-Type' => 'text/plain']);
}));

// 410 Gone for legacy dead archives (tags, categories, deprecated scripts)
$anonymousPage(Route::get('/tag/{any}', fn () => response('Resource permanently removed.', 410)))->where('any', '.*');
$anonymousPage(Route::get('/tags/{any}', fn () => response('Resource permanently removed.', 410)))->where('any', '.*');
$anonymousPage(Route::get('/category/{any}', fn () => response('Resource permanently removed.', 410)))->where('any', '.*');
$anonymousPage(Route::get('/out_ebook_v2.html', fn () => response('Resource permanently removed.', 410)));

// Root redirect to admin panel
Route::get('/', function () {
    return redirect('/portal/masuk');
});
