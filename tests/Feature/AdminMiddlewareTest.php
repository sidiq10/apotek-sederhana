<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_are_protected_by_middleware(): void
    {
        // Test that unauthenticated user cannot access admin routes
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');

        // Test that authenticated user without admin role cannot access admin routes
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get('/admin/dashboard');
        $response->assertStatus(403);

        // Test that authenticated admin can access admin routes
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    public function test_public_routes_are_accessible_to_authenticated_users(): void
    {
        // Test that authenticated user can access public routes
        $user = User::factory()->create(['role' => 'user']);
        $response = $this->actingAs($user)->get('/obats');
        $response->assertStatus(200);

        // Test that admin can also access public routes
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->get('/obats');
        $response->assertStatus(200);
    }
}
