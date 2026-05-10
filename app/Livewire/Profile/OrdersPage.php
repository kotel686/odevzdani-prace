<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Full-page Livewire component for displaying a list of the customer's orders.
 */
class OrdersPage extends Component
{
    /**
     * Retrieve the primary customer record associated with the authenticated user
     * and fetch all related orders along with their order lines to prevent N+1 issues.
     */
    #[Computed]
    public function orders(): Collection
    {
        /** @var User $user */
        $user = auth()->user();

        $customer = $user->customers()->first();

        return $customer
            ? $customer->orders()->with('lines')->latest()->get()
            : collect();
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.profile.orders-page', [
            'orders' => $this->orders(),
        ]);
    }
}
