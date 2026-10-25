<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_api_v1_health_check_returns_successful_response(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'app' => 'Japanese Learning App API',
                    'version' => 'v1',
                    'status' => 'healthy',
                ],
                'error' => null,
            ]);
    }
}
