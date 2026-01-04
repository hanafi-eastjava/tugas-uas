<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BasicSiteTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_homepage_loads()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_admin_can_access_dashboard()
    {
        $admin = \App\Models\User::factory()->create(['is_admin' => true]);
        $response = $this->actingAs($admin)->get('/admin/news');
        $response->assertStatus(200);
    }

    public function test_user_cannot_access_admin_panel()
    {
        $user = \App\Models\User::factory()->create(['is_admin' => false]);
        $response = $this->actingAs($user)->get('/admin/news');
        $response->assertStatus(403);
    }

    public function test_guest_redirected_to_login()
    {
        $response = $this->get('/admin/news');
        $response->assertRedirect('/login');
    }
}
