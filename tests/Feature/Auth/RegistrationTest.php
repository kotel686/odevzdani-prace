<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Verifies the project-specific locale persistence on user registration.
 * Stock Breeze auth flows (login, logout, password reset/update, generic
 * registration redirect) are not covered here — they exercise framework
 * code, not application logic.
 */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The locale active during checkout/registration is captured onto the
     * User row so transactional emails can later be rendered in the
     * customer's original language.
     */
    public function test_registration_persists_current_locale_on_user(): void
    {
        session(['locale' => 'cs']);

        $this->post('/register', [
            'name' => 'Lokalizovaný Uživatel',
            'email' => 'cs-user@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $user = User::where('email', 'cs-user@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('cs', $user->locale);
    }
}
