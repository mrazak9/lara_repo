<?php

namespace Tests\Feature;

use App\Models\Item;
use Database\Seeders\RepositoryCoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAndComplianceFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RepositoryCoreSeeder::class);
    }

    public function test_public_routes_include_security_headers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('x-content-type-options', 'nosniff')
            ->assertHeader('x-frame-options', 'SAMEORIGIN')
            ->assertHeader('referrer-policy', 'strict-origin-when-cross-origin')
            ->assertHeader('permissions-policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_oai_endpoint_is_rate_limited(): void
    {
        $this->get('/oai?verb=Identify')
            ->assertOk()
            ->assertHeader('x-ratelimit-limit')
            ->assertHeader('x-ratelimit-remaining');
    }

    public function test_permalink_remains_stable_after_non_slug_update(): void
    {
        $item = Item::query()
            ->where('status', 'published')
            ->where('visibility', 'public')
            ->firstOrFail();

        $oldSlug = $item->slug;
        $item->update(['title' => $item->title . ' Updated']);
        $item->refresh();

        $this->assertSame($oldSlug, $item->slug);
        $this->get('/items/' . $item->slug)->assertOk();
    }
}

