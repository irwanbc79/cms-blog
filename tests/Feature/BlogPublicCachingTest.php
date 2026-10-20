<?php

namespace Tests\Feature;

use App\Http\Middleware\PublicPageCache;
use App\Models\Article;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Tests\TestCase;

/**
 * Halaman blog publik wajib bisa di-cache CDN (tanpa Set-Cookie), sementara
 * form komentar tetap terlindungi verifikasi CSRF lewat endpoint token.
 *
 * Catatan: Laravel melewati verifikasi CSRF saat running unit tests, jadi
 * respons 419 tidak diuji di sini — kontrak middleware yang diuji secara
 * struktural via gatherRouteMiddleware().
 */
class BlogPublicCachingTest extends TestCase
{
    use RefreshDatabase;

    private const HOST = 'dira.test';

    private const SLUG = 'panduan-uji-cache-cdn';

    protected function setUp(): void
    {
        parent::setUp();

        $site = Site::create([
            'name' => 'Dira Test',
            'slug' => 'dira-test',
            'domain' => self::HOST,
            'is_active' => true,
        ]);

        Article::create([
            'site_id' => $site->id,
            'user_id' => User::factory()->create()->id,
            'title' => 'Panduan Uji Cache CDN Halaman Artikel',
            'slug' => self::SLUG,
            'excerpt' => 'Ringkasan artikel uji caching.',
            'content_html' => '<h2>Bagian Uji</h2><p>'.str_repeat('Konten uji caching halaman blog. ', 60).'</p>',
            'meta_description' => 'Deskripsi uji caching halaman artikel blog publik.',
            'status' => 'published',
            'editorial_status' => Article::EDITORIAL_APPROVED,
            'published_at' => now(),
            'word_count' => 200,
        ]);
    }

    public function test_halaman_artikel_cacheable_dan_tanpa_session_cookie(): void
    {
        $response = $this->get('http://'.self::HOST.'/blog/'.self::SLUG);

        $response->assertOk();
        $this->assertTrue($response->headers->getCacheControlDirective('public'));
        $this->assertSame('600', (string) $response->headers->getCacheControlDirective('s-maxage'));
        $this->assertCount(0, $response->headers->getCookies());
        $response->assertSee('id="comment-token"', false);
    }

    public function test_halaman_index_cacheable_dan_tanpa_session_cookie(): void
    {
        $response = $this->get('http://'.self::HOST.'/blog');

        $response->assertOk();
        $this->assertSame('600', (string) $response->headers->getCacheControlDirective('s-maxage'));
        $this->assertCount(0, $response->headers->getCookies());
    }

    public function test_sitemap_dan_feed_cacheable(): void
    {
        foreach (['/blog/sitemap.xml', '/blog/feed.xml'] as $path) {
            $response = $this->get('http://'.self::HOST.$path);

            $response->assertOk();
            $this->assertSame('600', (string) $response->headers->getCacheControlDirective('s-maxage'), $path);
            $this->assertCount(0, $response->headers->getCookies(), $path);
        }
    }

    public function test_endpoint_csrf_token_mengembalikan_token_dan_tidak_di_cache(): void
    {
        $response = $this->get('http://'.self::HOST.'/blog/csrf-token');

        $response->assertOk();
        $response->assertJsonStructure(['token']);
        $this->assertNotEmpty($response->json('token'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
        $this->assertNotEmpty($response->headers->getCookies());
    }

    public function test_komentar_bisa_dikirim_dengan_token_dari_endpoint(): void
    {
        $tokenResponse = $this->get('http://'.self::HOST.'/blog/csrf-token');

        $sessionCookie = collect($tokenResponse->headers->getCookies())
            ->first(fn ($cookie) => str_contains($cookie->getName(), 'session'));
        $this->assertNotNull($sessionCookie, 'Endpoint token harus memulai session.');

        $response = $this->withUnencryptedCookie($sessionCookie->getName(), $sessionCookie->getValue())
            ->post('http://'.self::HOST.'/blog/'.self::SLUG.'/comments', [
                '_token' => $tokenResponse->json('token'),
                'name' => 'Budi Uji',
                'email' => 'budi@example.test',
                'content' => 'Komentar uji dari test suite.',
            ]);

        $response->assertRedirect('http://'.self::HOST.'/blog/'.self::SLUG.'#komentar-terkirim');
        $this->assertDatabaseHas('comments', [
            'name' => 'Budi Uji',
            'is_approved' => false,
        ]);
    }

    public function test_route_publik_melepas_session_dan_memakai_middleware_cache(): void
    {
        $middleware = $this->routeMiddleware('blog.show');

        $this->assertContains(PublicPageCache::class, $middleware);
        $this->assertNotContains(StartSession::class, $middleware);
        $this->assertNotContains(ShareErrorsFromSession::class, $middleware);
        $this->assertNotContains(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, $middleware);
    }

    public function test_route_komentar_tetap_memakai_session_dan_csrf(): void
    {
        $middleware = $this->routeMiddleware('blog.comments.store');

        $this->assertContains(StartSession::class, $middleware);
        $this->assertContains(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class, $middleware);
        $this->assertNotContains(PublicPageCache::class, $middleware);
    }

    /**
     * @return array<int, string>
     */
    private function routeMiddleware(string $name): array
    {
        $router = app('router');

        $route = collect($router->getRoutes()->getRoutes())
            ->first(fn ($route) => $route->getName() === $name);

        $this->assertNotNull($route, "Route {$name} tidak terdaftar.");

        return $router->gatherRouteMiddleware($route);
    }
}
