<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_with_correct_password_is_sent_to_the_dashboard(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia-baru']);

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'rahasia-baru'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $admin = User::factory()->create(['password' => 'rahasia-baru']);

        $this->from(route('login'))
            ->post(route('login.store'), ['email' => $admin->email, 'password' => 'tepuktangan'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }

    public function test_admin_stays_logged_in_and_sees_the_same_public_page_as_visitors(): void
    {
        $visitorHtml = $this->get(route('gallery'))->assertOk()->getContent();

        $admin = User::factory()->create();
        $adminHtml = $this->actingAs($admin)->get(route('gallery'))->assertOk()->getContent();

        $this->assertAuthenticatedAs($admin);
        $this->assertSame(
            preg_replace('/name="_token" value="[^"]+"/', '', $visitorHtml),
            preg_replace('/name="_token" value="[^"]+"/', '', $adminHtml),
        );
    }
}
