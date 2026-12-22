<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BootstrapAdminTest extends TestCase
{
    use RefreshDatabase;

    private function configure(string $email, string $password): void
    {
        config(['app.bootstrap_admin' => compact('email', 'password')]);
    }

    public function test_it_creates_one_admin_who_can_sign_in(): void
    {
        $this->configure('Head@school.test', 'a-long-password');

        $this->artisan('admin:bootstrap')->assertSuccessful();
        $this->artisan('admin:bootstrap')->assertSuccessful();

        $this->assertSame(1, User::where('role', 'admin')->count());
        $this->post('/login', ['email' => 'head@school.test', 'password' => 'a-long-password']);
        $this->assertAuthenticated();
    }

    public function test_it_does_nothing_without_credentials(): void
    {
        $this->configure('', '');

        $this->artisan('admin:bootstrap')->assertSuccessful();

        $this->assertSame(0, User::count());
    }

    public function test_it_rejects_a_short_password(): void
    {
        $this->configure('head@school.test', 'short');

        $this->artisan('admin:bootstrap')->assertFailed();
    }

    public function test_it_never_promotes_an_existing_account(): void
    {
        $user = User::factory()->create(['email' => 'head@school.test', 'role' => 'pending', 'status' => 'pending']);
        $this->configure('head@school.test', 'a-long-password');

        $this->artisan('admin:bootstrap')->assertFailed();

        $this->assertSame('pending', $user->fresh()->role);
    }
}
