<?php

namespace Tests\Feature\Middleware;

use App\Http\Middleware\EnsureActiveCustomer;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the EnsureActiveCustomer middleware covering
 * auto-selection for single customer, redirect for multiple customers,
 * and pass-through for guest/session-set users.
 */
#[Group('middleware.ensure-active-customer')]
class EnsureActiveCustomerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', EnsureActiveCustomer::class])
            ->get('/test-protected', fn () => response('OK'))
            ->name('test.protected');

        Route::middleware(['web'])
            ->get('/select-customer', fn () => response('select'))
            ->name('customer.select');

        Route::middleware(['web'])
            ->post('/set-customer', fn () => response('set'))
            ->name('customer.set');
    }

    /**
     * Test that a guest user passes through the middleware without redirect.
     */
    public function test_guest_user_passes_through(): void
    {
        $response = $this->get('/test-protected');

        $response->assertOk();
        $response->assertSee('OK');
    }

    /**
     * Test that a user with a single customer gets auto-selected.
     */
    public function test_single_customer_is_auto_selected(): void
    {
        $user = User::factory()->create();

        // UserObserver auto-creates a customer on user creation.
        $customer = $user->customers()->first();

        $response = $this->actingAs($user)->get('/test-protected');

        // The middleware auto-selects the customer and passes through.
        // A 302 may occur if another middleware (e.g. StorefrontCurrency) redirects.
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
        $response->assertSessionHas('active_customer_id', $customer->id);
    }

    /**
     * Test that a user with multiple customers is redirected to selection.
     */
    public function test_multiple_customers_redirects_to_selection(): void
    {
        $user = User::factory()->create();

        $customer1 = Customer::create([
            'first_name' => 'Company',
            'last_name' => 'One',
        ]);

        $customer2 = Customer::create([
            'first_name' => 'Company',
            'last_name' => 'Two',
        ]);

        $customer1->users()->attach($user->id, ['role' => 'admin']);
        $customer2->users()->attach($user->id, ['role' => 'member']);

        $response = $this->actingAs($user)->get('/test-protected');

        $response->assertRedirect(route('customer.select'));
    }

    /**
     * Test that the middleware passes through when active_customer_id is already in session.
     */
    public function test_passes_through_when_customer_already_set_in_session(): void
    {
        $user = User::factory()->create();

        $customer1 = Customer::create([
            'first_name' => 'Company',
            'last_name' => 'One',
        ]);

        $customer2 = Customer::create([
            'first_name' => 'Company',
            'last_name' => 'Two',
        ]);

        $customer1->users()->attach($user->id, ['role' => 'admin']);
        $customer2->users()->attach($user->id, ['role' => 'member']);

        $response = $this->actingAs($user)
            ->withSession(['active_customer_id' => $customer1->id])
            ->get('/test-protected');

        $response->assertOk();
    }

    /**
     * Test that the customer.select route is not redirected in a loop.
     */
    public function test_customer_select_route_is_not_redirected(): void
    {
        $user = User::factory()->create();

        $customer1 = Customer::create([
            'first_name' => 'Company',
            'last_name' => 'One',
        ]);

        $customer2 = Customer::create([
            'first_name' => 'Company',
            'last_name' => 'Two',
        ]);

        $customer1->users()->attach($user->id, ['role' => 'admin']);
        $customer2->users()->attach($user->id, ['role' => 'member']);

        $response = $this->actingAs($user)->get('/select-customer');

        $response->assertOk();
    }

}
