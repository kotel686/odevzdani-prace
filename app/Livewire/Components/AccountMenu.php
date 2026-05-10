<?php

namespace App\Livewire\Components;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Livewire component for managing the user account dropdown menu.
 * * Handles the visibility state of the menu and user authentication actions like logout.
 */
class AccountMenu extends Component
{
    /**
     * Indicates whether the account menu dropdown is currently visible.
     *
     * @var bool
     */
    public $accountVisible = false;

    /**
     * Toggle the visibility state of the account menu.
     *
     * @return void
     */
    public function toggle()
    {
        $this->accountVisible = ! $this->accountVisible;
    }

    /**
     * Log the user out of the application.
     * * Invalidates the current session and regenerates the CSRF token
     * to ensure security and clear any stored states (like active_customer_id).
     *
     * @return RedirectResponse|Redirector
     */
    public function logout()
    {
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }

    /**
     * Render the component view.
     *
     * @return View
     */
    public function render()
    {
        return view('livewire.components.account-menu');
    }
}
