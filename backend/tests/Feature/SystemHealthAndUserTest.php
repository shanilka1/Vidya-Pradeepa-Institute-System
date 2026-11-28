<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemHealthAndUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_health_endpoint_reports_ok_and_database_connection(): void
    {
        $response = $this->getJson('/api/health');

        $response
            ->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'service' => 'vidya-pradeepa-api',
                'database' => [
                    'connected' => true,
                ],
            ]);
    }

    public function test_user_can_be_created_with_institute_role_and_status(): void
    {
        $user = User::factory()->create([
            'name' => 'RDSL Randeniya',
            'email' => 'randeniya@vidyapradeepa.lk',
            'phone' => '+94771234567',
            'role_code' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'randeniya@vidyapradeepa.lk',
            'role_code' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }
}
