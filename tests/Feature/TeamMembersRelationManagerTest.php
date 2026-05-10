<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tests for team member management in the admin panel,
 * covering the CustomerInvitation model, Customer relationship,
 * invitation acceptance, and cancellation.
 */
class TeamMembersRelationManagerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a CustomerInvitation can be created via the model.
     */
    public function test_customer_invitation_can_be_created(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $invitation = CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'newmember@example.com',
            'role' => 'member',
            'token' => 'test-token-abc123',
        ]);

        $this->assertDatabaseHas('customer_invitations', [
            'customer_id' => $customer->id,
            'email' => 'newmember@example.com',
            'role' => 'member',
            'token' => 'test-token-abc123',
        ]);

        $this->assertEquals($customer->id, $invitation->customer->id);
    }

    /**
     * Test that Customer has a pendingInvitations relationship.
     */
    public function test_customer_has_pending_invitations_relationship(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'user1@example.com',
            'role' => 'member',
            'token' => 'token-1',
        ]);

        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'user2@example.com',
            'role' => 'admin',
            'token' => 'token-2',
        ]);

        $this->assertCount(2, $customer->pendingInvitations);
    }

    /**
     * Test that users can be attached to a customer with a role.
     */
    public function test_user_can_be_attached_to_customer_with_role(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $user = User::factory()->create();
        $customer->users()->attach($user->id, ['role' => 'admin']);

        $this->assertDatabaseHas('lunar_customer_user', [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);
    }

    /**
     * Test that a user's role can be updated via the pivot.
     */
    public function test_user_role_can_be_updated(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $user = User::factory()->create();
        $customer->users()->attach($user->id, ['role' => 'member']);

        $customer->users()->updateExistingPivot($user->id, ['role' => 'admin']);

        $this->assertDatabaseHas('lunar_customer_user', [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);
    }

    /**
     * Test that a user can be detached from a customer team.
     */
    public function test_user_can_be_removed_from_team(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $user = User::factory()->create();
        $customer->users()->attach($user->id, ['role' => 'member']);

        $customer->users()->detach($user->id);

        $this->assertDatabaseMissing('lunar_customer_user', [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
        ]);
    }

    /**
     * Test that an invitation can be accepted by an existing user via the token URL.
     */
    public function test_existing_user_can_accept_invitation(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $user = User::factory()->create(['email' => 'invited@example.com']);

        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'invited@example.com',
            'role' => 'member',
            'token' => 'accept-token-123',
        ]);

        $response = $this->get(route('team.invitation.accept', 'accept-token-123'));

        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('lunar_customer_user', [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'role' => 'member',
        ]);

        $this->assertDatabaseMissing('customer_invitations', [
            'token' => 'accept-token-123',
        ]);
    }

    /**
     * Test that an invalid invitation token returns error.
     */
    public function test_invalid_invitation_token_returns_error(): void
    {
        $response = $this->get(route('team.invitation.accept', 'nonexistent-token'));

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    /**
     * Test that an invitation for a non-registered user redirects to register.
     */
    public function test_unregistered_user_invitation_redirects_to_register(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'newuser@example.com',
            'role' => 'member',
            'token' => 'register-token-456',
        ]);

        $response = $this->get(route('team.invitation.accept', 'register-token-456'));

        $response->assertRedirect(route('register'));
        $response->assertSessionHas('pending_invitation_token', 'register-token-456');
    }

    /**
     * Test that pending invitation is auto-accepted when user registers.
     */
    public function test_pending_invitation_auto_accepted_on_registration(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'newuser@example.com',
            'role' => 'admin',
            'token' => 'auto-accept-token',
        ]);

        $this->post('/register', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $user = User::where('email', 'newuser@example.com')->first();
        $this->assertNotNull($user);

        $this->assertDatabaseHas('lunar_customer_user', [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'role' => 'admin',
        ]);

        $this->assertDatabaseMissing('customer_invitations', [
            'email' => 'newuser@example.com',
        ]);
    }

    /**
     * Test that the CustomerPolicy manageTeam check works for admin role.
     */
    public function test_admin_user_can_manage_team(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $admin = User::factory()->create();
        $customer->users()->attach($admin->id, ['role' => 'admin']);

        $this->assertTrue($admin->can('manageTeam', $customer));
    }

    /**
     * Test that non-admin users cannot manage the team.
     */
    public function test_member_user_cannot_manage_team(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        $member = User::factory()->create();
        $customer->users()->attach($member->id, ['role' => 'member']);

        $this->assertFalse($member->can('manageTeam', $customer));
    }

    /**
     * Test that updateOrCreate properly handles duplicate invitation emails.
     */
    public function test_invitation_update_or_create_handles_duplicates(): void
    {
        $customer = Customer::create([
            'first_name' => 'Test',
            'last_name' => 'Company',
        ]);

        CustomerInvitation::updateOrCreate(
            ['customer_id' => $customer->id, 'email' => 'duplicate@example.com'],
            ['role' => 'member', 'token' => 'first-token']
        );

        CustomerInvitation::updateOrCreate(
            ['customer_id' => $customer->id, 'email' => 'duplicate@example.com'],
            ['role' => 'admin', 'token' => 'second-token']
        );

        $this->assertCount(1, CustomerInvitation::where('email', 'duplicate@example.com')->get());

        $invitation = CustomerInvitation::where('email', 'duplicate@example.com')->first();
        $this->assertEquals('admin', $invitation->role);
        $this->assertEquals('second-token', $invitation->token);
    }
}
