<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_without_being_logged_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'BookVault Reader',
            'email' => 'reader@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
        ]);

        $response->assertRedirectToRoute('login');
        $response->assertSessionHas('success', 'Account created successfully! You can now sign in.');
        $this->assertGuest();
        $this->assertDatabaseHas('users', ['email' => 'reader@example.com']);
        $this->assertTrue(Hash::check('secure-password', User::where('email', 'reader@example.com')->firstOrFail()->password));
    }

    public function test_registration_rejects_short_or_mismatched_passwords(): void
    {
        $response = $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'BookVault Reader',
                'email' => 'reader@example.com',
                'password' => 'short',
                'password_confirmation' => 'different',
            ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseMissing('users', ['email' => 'reader@example.com']);
    }

    public function test_duplicate_email_registration_is_rejected(): void
    {
        User::factory()->create(['email' => 'reader@example.com']);

        $response = $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Another Reader',
                'email' => 'reader@example.com',
                'password' => 'secure-password',
                'password_confirmation' => 'secure-password',
            ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registered_user_can_sign_in_with_their_password(): void
    {
        $user = User::factory()->create([
            'email' => 'reader@example.com',
            'password' => Hash::make('secure-password'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'reader@example.com',
            'password' => 'secure-password',
        ]);

        $response->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_login_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'reader@example.com',
            'password' => Hash::make('secure-password'),
        ]);

        $response = $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'reader@example.com',
                'password' => 'wrong-password',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email' => 'Invalid email address or password.']);
        $this->assertGuest();
    }
}
