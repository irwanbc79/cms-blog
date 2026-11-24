<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_api_rejects_when_secret_is_empty(): void
    {
        Config::set('services.admin_api.secret', '');

        $this->withToken('')
            ->getJson('/api/admin/sites')
            ->assertStatus(401);

        $this->withToken('anything')
            ->getJson('/api/admin/sites')
            ->assertStatus(401);
    }

    public function test_admin_api_accepts_valid_secret_only(): void
    {
        Config::set('services.admin_api.secret', 'super-secret-token-123');

        $this->withToken('wrong-token')
            ->getJson('/api/admin/sites')
            ->assertStatus(401);

        $this->withToken('super-secret-token-123')
            ->getJson('/api/admin/sites')
            ->assertStatus(200);
    }

    public function test_site_resolver_normalizes_www_host_and_escapes_json_ld(): void
    {
        $user = User::factory()->create();
        $site = Site::create([
            'name' => 'GMA World',
            'slug' => 'gma-world',
            'domain' => 'gma-world.id',
            'is_active' => true,
        ]);

        $article = Article::create([
            'site_id' => $site->id,
            'user_id' => $user->id,
            'title' => 'Panduan </script><script>alert(1)</script> Ekspor',
            'slug' => 'panduan-ekspor-aman',
            'excerpt' => 'Ringkasan aman',
            'content_html' => '<p>Konten artikel.</p>',
            'status' => 'published',
            'editorial_status' => 'approved',
            'published_at' => now()->subHour(),
            'pillar' => 'logistik',
        ]);

        $article->comments()->create([
            'name' => "Budi & Co's",
            'email' => 'budi@example.com',
            'content' => 'Terima kasih "tim" & sukses selalu!',
            'is_approved' => true,
        ]);

        $response = $this->get('http://www.gma-world.id/blog/panduan-ekspor-aman');

        $response->assertStatus(200);
        // Must not contain unescaped </script> inside JSON-LD
        $response->assertDontSee('</script><script>alert(1)</script>', false);
        // Must not double-escape comment text
        $response->assertDontSee('&amp;amp;', false);
    }
}
