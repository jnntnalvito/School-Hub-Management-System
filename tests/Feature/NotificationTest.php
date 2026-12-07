<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $this->get('/notifications')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_see_the_notifications_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/notifications')
            ->assertOk()
            ->assertSee('New announcement posted')
            ->assertSee('Mark all as read');
    }

    public function test_the_bell_dropdown_is_rendered_on_other_pages(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('View all notifications');
    }
}
