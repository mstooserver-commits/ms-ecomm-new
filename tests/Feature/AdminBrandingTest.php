<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_uses_the_ms_furniture_branding(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('MS Furniture')
            ->assertSee('images/ms-furniture-logo.svg', false)
            ->assertDontSee('images/brand/zorrusso-logo.png', false)
            ->assertSee('css/admin-theme.css', false);
    }

    public function test_admin_can_open_the_inquiries_screen(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get('/admin/inquiries')
            ->assertOk()
            ->assertSee('Inquiries')
            ->assertSee('No inquiries');
    }
}
