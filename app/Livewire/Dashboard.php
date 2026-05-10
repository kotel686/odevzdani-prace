<?php

namespace App\Livewire;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Lunar\Models\Order;

/**
 * Full-page Livewire component for the authenticated user's dashboard.
 *
 * Displays key business metrics for the active customer including
 * order counts, revenue totals, team member counts, and recent orders.
 */
class Dashboard extends Component
{
    /**
     * The active customer for the current session.
     */
    public Customer $customer;

    /**
     * Initialize the component with the authenticated user's active customer.
     */
    public function mount(): void
    {
        /** @var User $user */
        $user = auth()->user();
        $this->customer = $user->currentCustomer();
    }

    /**
     * Get the total number of orders for the active customer.
     */
    #[Computed]
    public function totalOrders(): int
    {
        return $this->customer->orders()->count();
    }

    /**
     * Get the number of orders placed in the last 30 days.
     */
    #[Computed]
    public function recentOrdersCount(): int
    {
        return $this->customer->orders()
            ->where('placed_at', '>=', now()->subDays(30))
            ->count();
    }

    /**
     * Get the number of team members belonging to the active customer.
     */
    #[Computed]
    public function teamMembersCount(): int
    {
        return $this->customer->users()->count();
    }

    /**
     * Get the number of pending team invitations for the active customer.
     */
    #[Computed]
    public function pendingInvitationsCount(): int
    {
        return $this->customer->pendingInvitations()->count();
    }

    /**
     * Get order counts grouped by status for the active customer.
     *
     * @return array<string, int>
     */
    #[Computed]
    public function ordersByStatus(): array
    {
        return $this->customer->orders()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    /**
     * Get the five most recent orders for the active customer.
     *
     * @return Collection<int, Order>
     */
    #[Computed]
    public function recentOrders(): Collection
    {
        return $this->customer->orders()
            ->with('billingAddress')
            ->latest('placed_at')
            ->limit(5)
            ->get();
    }

    /**
     * Render the dashboard view.
     */
    public function render(): View
    {
        return view('livewire.dashboard');
    }
}
