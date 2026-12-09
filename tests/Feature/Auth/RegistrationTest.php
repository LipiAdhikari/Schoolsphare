<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_signup_creates_a_pending_account_that_cannot_sign_in(): void
    {
        $this->get('/register')->assertOk();

        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/login');

        $this->post('/login', ['email' => 'test@example.com', 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_approve_a_request_but_not_as_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'active']);
        $applicant = User::factory()->create(['role' => 'pending', 'status' => 'pending']);
        $url = route('admin.account-requests.approve', $applicant);

        $this->actingAs($admin)->get(route('admin.account-requests.index'))->assertOk()->assertSee($applicant->email);
        $this->actingAs($admin)->patch($url, ['role' => 'admin'])->assertSessionHasErrors('role');
        $this->actingAs($admin)->patch($url, ['role' => 'student']);

        $this->assertDatabaseHas('users', ['id' => $applicant->id, 'role' => 'student', 'status' => 'active']);
    }

    public function test_non_admin_cannot_see_requests(): void
    {
        $student = User::factory()->create(['role' => 'student', 'status' => 'active']);

        $this->actingAs($student)->get(route('admin.account-requests.index'))->assertForbidden();
    }
}
