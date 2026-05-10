<?php

namespace Tests\Feature\Observers;

use App\Models\Customer;
use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the UserObserver covering automatic customer creation
 * on registration and pending invitation acceptance.
 */
#[Group('observers.user')]
class UserObserverTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that creating a user automatically creates a personal customer profile.
     */
    public function test_creating_user_creates_customer_profile(): void
    {
        $user = User::factory()->create(['name' => 'John Doe']);

        $customer = $user->customers()->first();

        $this->assertNotNull($customer);
        $this->assertEquals('John', $customer->first_name);
        $this->assertEquals('Doe', $customer->last_name);
    }

    /**
     * Test that the user is attached to the auto-created customer as admin.
     */
    public function test_user_is_attached_as_admin_to_own_customer(): void
    {
        $user = User::factory()->create(['name' => 'Jane Smith']);

        $customer = $user->customers()->first();

        $this->assertNotNull($customer);
        $this->assertEquals('admin', $customer->users()->where('user_id', $user->id)->first()->pivot->role);
    }

    /**
     * Test that pending invitations are accepted on user creation.
     */
    public function test_accepts_pending_invitations_on_registration(): void
    {
        $existingCustomer = Customer::create([
            'first_name' => 'Acme',
            'last_name' => 'Corp',
        ]);

        CustomerInvitation::create([
            'customer_id' => $existingCustomer->id,
            'email' => 'newuser@example.com',
            'role' => 'member',
            'token' => 'test-token-123',
        ]);

        $user = User::factory()->create([
            'name' => 'New User',
            'email' => 'newuser@example.com',
        ]);

        // The user should now be attached to the inviting customer
        $this->assertTrue(
            $existingCustomer->users()->where('user_id', $user->id)->exists()
        );

        // The user should have the 'member' role on that team
        $pivot = $existingCustomer->users()->where('user_id', $user->id)->first()->pivot;
        $this->assertEquals('member', $pivot->role);
    }

    /**
     * Test that invitations are deleted after acceptance.
     */
    public function test_invitations_are_cleaned_up_after_acceptance(): void
    {
        $existingCustomer = Customer::create([
            'first_name' => 'Acme',
            'last_name' => 'Corp',
        ]);

        CustomerInvitation::create([
            'customer_id' => $existingCustomer->id,
            'email' => 'cleanup@example.com',
            'role' => 'admin',
            'token' => 'cleanup-token',
        ]);

        User::factory()->create([
            'name' => 'Cleanup User',
            'email' => 'cleanup@example.com',
        ]);

        $this->assertDatabaseMissing('customer_invitations', [
            'email' => 'cleanup@example.com',
        ]);
    }

    /**
     * Test that multiple pending invitations are all accepted.
     */
    public function test_multiple_invitations_are_all_accepted(): void
    {
        $customer1 = Customer::create([
            'first_name' => 'Team',
            'last_name' => 'Alpha',
        ]);

        $customer2 = Customer::create([
            'first_name' => 'Team',
            'last_name' => 'Beta',
        ]);

        CustomerInvitation::create([
            'customer_id' => $customer1->id,
            'email' => 'multi@example.com',
            'role' => 'member',
            'token' => 'token-1',
        ]);

        CustomerInvitation::create([
            'customer_id' => $customer2->id,
            'email' => 'multi@example.com',
            'role' => 'admin',
            'token' => 'token-2',
        ]);

        $user = User::factory()->create([
            'name' => 'Multi User',
            'email' => 'multi@example.com',
        ]);

        // User should be in 3 customers: personal + 2 invited
        $this->assertEquals(3, $user->customers()->count());
        $this->assertTrue($customer1->users()->where('user_id', $user->id)->exists());
        $this->assertTrue($customer2->users()->where('user_id', $user->id)->exists());
    }

    /**
     * Test that user with no pending invitations still gets a customer profile.
     */
    public function test_user_without_invitations_still_gets_customer(): void
    {
        $user = User::factory()->create([
            'name' => 'Solo User',
            'email' => 'solo@example.com',
        ]);

        $this->assertEquals(1, $user->customers()->count());
        $this->assertDatabaseMissing('customer_invitations', [
            'email' => 'solo@example.com',
        ]);
    }
}
