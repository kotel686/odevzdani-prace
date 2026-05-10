<?php

namespace App\Http\Controllers;

use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for handling the team invitation link acceptance.
 */
class TeamInvitationController extends Controller
{
    /**
     * Link the registered user to the customer team and cleanup the token.
     * * @param string $token
     */
    public function accept(string $token)
    {
        $invitation = CustomerInvitation::with('customer')->where('token', $token)->firstOrFail();
        $user = User::where('email', $invitation->email)->firstOrFail();

        $invitation->customer->users()->syncWithoutDetaching([
            $user->id => ['role' => $invitation->role]
        ]);

        $customerName = $invitation->customer->name;
        $invitation->delete();

        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('status', __('profile.team.notifications.not_logged_in'));
        }

        return redirect()->route('dashboard')
            ->with('status', __('profile.team.notifications.accepted', ['name' => $customerName]));
    }
}