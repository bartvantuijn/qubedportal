<?php

namespace Tests\Feature;

use App\Models\License;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LicenseValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_license_with_a_future_expiry_date_is_valid(): void
    {
        $license = License::factory()->create([
            'expires_at' => now()->addDay(),
        ]);

        $response = $this->postJson('/api/license/validate', [
            'key' => $license->key,
            'domain' => $license->domain,
        ]);

        $response->assertOk()->assertJson([
            'status' => 'valid',
        ]);

        $this->assertNotNull($license->fresh()->verified_at);
    }

    public function test_an_expired_license_is_invalid(): void
    {
        $license = License::factory()->create([
            'expires_at' => now()->subDay(),
        ]);

        $response = $this->postJson('/api/license/validate', [
            'key' => $license->key,
            'domain' => $license->domain,
        ]);

        $response->assertForbidden()->assertJson([
            'status' => 'invalid',
            'message' => 'Licentie is verlopen.',
        ]);
    }

    public function test_a_license_without_an_expiry_date_is_valid(): void
    {
        $license = License::factory()->create([
            'expires_at' => null,
        ]);

        $response = $this->postJson('/api/license/validate', [
            'key' => $license->key,
            'domain' => $license->domain,
        ]);

        $response->assertOk()->assertJson([
            'status' => 'valid',
        ]);
    }
}
