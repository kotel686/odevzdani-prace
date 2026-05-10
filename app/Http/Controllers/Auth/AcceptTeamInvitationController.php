<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\CustomerInvitation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handles the acceptance of team invitation tokens.
 *
 * When an invited user clicks the invitation link, this controller validates
 * the token, attaches the user to the customer organization, and cleans up
 * the invitation record.
 */
class AcceptTeamInvitationController extends Controller
{
    /**
     * Accept a team invitation using the provided token.
     *
     * @param string $token The unique invitation token from the email link.
     */
    public function __invoke(Request $request, string $token): RedirectResponse
    {
        $invitation = CustomerInvitation::where('token', $token)->first();

        if (! $invitation) {
            return redirect()->route('login')
                ->with('error', __('emails.team_invitation_invalid'));
        }

        $user = User::where('email', $invitation->email)->first();

        if (! $user) {
            session(['pending_invitation_token' => $token]);

            return redirect()->route('register')
                ->with('status', __('emails.team_invitation_register_first'))
                ->withInput(['email' => $invitation->email]);
        }

        $customer = $invitation->customer;

        if (! $customer) {
            $invitation->delete();

            return redirect()->route('login')
                ->with('error', __('emails.team_invitation_invalid'));
        }

        if (! $customer->users()->where('user_id', $user->id)->exists()) {
            $customer->users()->attach($user->id, ['role' => $invitation->role]);
        }

        $invitation->delete();

        return redirect()->route('login')
            ->with('status', __('emails.team_invitation_accepted', ['team' => $customer->fullName]));
    }
}
