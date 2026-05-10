<?php

namespace App\Livewire\Customer;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Livewire component for selecting the active customer profile.
 * * Handles the scenario where a user belongs to multiple customers (e.g., B2B).
 * Sets the chosen customer ID in the session and redirects the user.
 */
class SelectCustomer extends Component
{
    /**
     * Set the active customer and redirect to the intended page.
     *
     * @return RedirectResponse|void
     */
    public function selectCustomer(int $customerId)
    {
        /** @var User $user */
        $user = Auth::user();

        $exists = $user->customers()->where('lunar_customers.id', $customerId)->exists();

        if ($exists) {
            session()->put('active_customer_id', $customerId);

            return redirect()->intended(route('profile.orders'));
        }
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.customer.select-customer', [
            'customers' => Auth::user()->customers()->get(),
        ])->layout('layouts.storefront');
    }
}
