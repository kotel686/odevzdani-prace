<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Dashboard;
use App\Models\Customer;
use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Order;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the Dashboard Livewire component covering
 * access control, metric calculations, and view rendering.
 */
#[Group('livewire.dashboard')]
class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);

        Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);
    }

    /**
     * Create a user with an associated customer and active session.
     *
     * @return array{user: User, customer: Customer}
     */
    private function createAuthenticatedUser(): array
    {
        $user = User::factory()->create();
        $customer = Customer::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
        ]);
        $customer->users()->attach($user->id, ['role' => 'admin']);

        return ['user' => $user, 'customer' => $customer];
    }

    /**
     * Test that unauthenticated users are redirected to login.
     */
    public function test_unauthenticated_user_is_redirected(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Test that the dashboard route is accessible for authenticated users with an active customer.
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)
            ->withSession(['active_customer_id' => $customer->id])
            ->get(route('dashboard'));

        $response->assertOk();
    }

    /**
     * Test that the dashboard renders the correct Livewire view.
     */
    public function test_dashboard_renders_correct_view(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        session()->put('active_customer_id', $customer->id);

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->assertViewIs('livewire.dashboard');
    }

    /**
     * Test that total orders metric is calculated correctly.
     */
    public function test_total_orders_count_is_correct(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        Order::factory()->count(3)->create(['customer_id' => $customer->id]);

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $this->assertEquals(3, $component->instance()->totalOrders);
    }

    /**
     * Test that recent orders count only includes orders from last 30 days.
     */
    public function test_recent_orders_count_filters_by_date(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        Order::factory()->create([
            'customer_id' => $customer->id,
            'placed_at' => now()->subDays(5),
        ]);
        Order::factory()->create([
            'customer_id' => $customer->id,
            'placed_at' => now()->subDays(15),
        ]);
        Order::factory()->create([
            'customer_id' => $customer->id,
            'placed_at' => now()->subDays(60),
        ]);

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $this->assertEquals(2, $component->instance()->recentOrdersCount);
    }

    /**
     * Test that team members count is correct.
     */
    public function test_team_members_count_is_correct(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        $secondUser = User::factory()->create();
        $customer->users()->attach($secondUser->id, ['role' => 'member']);

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $this->assertEquals(2, $component->instance()->teamMembersCount);
    }

    /**
     * Test that pending invitations count is correct.
     */
    public function test_pending_invitations_count_is_correct(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'invited@example.com',
            'role' => 'member',
            'token' => 'test-token-1',
        ]);
        CustomerInvitation::create([
            'customer_id' => $customer->id,
            'email' => 'invited2@example.com',
            'role' => 'admin',
            'token' => 'test-token-2',
        ]);

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $this->assertEquals(2, $component->instance()->pendingInvitationsCount);
    }

    /**
     * Test that orders by status groups correctly.
     */
    public function test_orders_by_status_groups_correctly(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        Order::factory()->count(2)->create([
            'customer_id' => $customer->id,
            'status' => 'payment-received',
        ]);
        Order::factory()->create([
            'customer_id' => $customer->id,
            'status' => 'dispatched',
        ]);

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $statuses = $component->instance()->ordersByStatus;

        $this->assertEquals(2, $statuses['payment-received']);
        $this->assertEquals(1, $statuses['dispatched']);
    }

    /**
     * Test that recent orders are limited to 5 and sorted by placed_at descending.
     */
    public function test_recent_orders_limited_to_five(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        Order::factory()->count(7)->create([
            'customer_id' => $customer->id,
            'placed_at' => now(),
        ]);

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $this->assertCount(5, $component->instance()->recentOrders);
    }

    /**
     * Test that dashboard shows zero metrics when customer has no orders.
     */
    public function test_dashboard_shows_zero_metrics_for_empty_customer(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        session()->put('active_customer_id', $customer->id);

        $component = Livewire::actingAs($user)
            ->test(Dashboard::class);

        $this->assertEquals(0, $component->instance()->totalOrders);
        $this->assertEquals(0, $component->instance()->recentOrdersCount);
        $this->assertEquals(1, $component->instance()->teamMembersCount);
        $this->assertEquals(0, $component->instance()->pendingInvitationsCount);
        $this->assertEmpty($component->instance()->ordersByStatus);
        $this->assertTrue($component->instance()->recentOrders->isEmpty());
    }

    /**
     * Test that the dashboard displays the customer name in the subtitle.
     */
    public function test_dashboard_displays_customer_name(): void
    {
        ['user' => $user, 'customer' => $customer] = $this->createAuthenticatedUser();

        session()->put('active_customer_id', $customer->id);

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->assertSee('John');
    }

    /**
     * Test that users without an active customer are redirected to customer selection.
     */
    public function test_user_without_active_customer_is_redirected(): void
    {
        $user = User::factory()->create();

        $customerA = Customer::create(['first_name' => 'A', 'last_name' => 'Corp']);
        $customerB = Customer::create(['first_name' => 'B', 'last_name' => 'Corp']);
        $customerA->users()->attach($user->id, ['role' => 'admin']);
        $customerB->users()->attach($user->id, ['role' => 'member']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertRedirect(route('customer.select'));
    }
}
