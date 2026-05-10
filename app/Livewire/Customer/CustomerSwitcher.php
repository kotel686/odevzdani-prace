<?php

namespace App\Livewire\Customer;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Livewire component for switching the active customer profile via a navigation dropdown.
 * * This component allows users who belong to multiple customer accounts (e.g., B2B)
 * to seamlessly switch between them without logging out.
 */
class CustomerSwitcher extends Component
{
    /**
     * Change the active customer in the session and reload the page.
     *
     * @param  int  $customerId  The ID of the selected customer.
     * @return RedirectResponse|void
     */
    public function switchCustomer(int $customerId)
    {
        /** @var User $user */
        $user = Auth::user();

        $exists = $user->customers()->where('lunar_customers.id', $customerId)->exists();

        if ($exists) {

            $this->redirect(request()->header('Referer') ?? url()->previous());

            session()->put('active_customer_id', $customerId);

            return redirect()->back();
        }
    }

    /**
     * Render the customer switcher dropdown view.
     */
    public function render(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $customers = $user->customers()->get();
        $activeCustomerId = session('active_customer_id');

        $activeCustomer = $customers->firstWhere('id', $activeCustomerId) ?? $customers->first();

        return view('livewire.customer.customer-switcher', [
            'customers' => $customers,
            'activeCustomer' => $activeCustomer,
        ]);
    }
}
