<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerInvitation;
use Illuminate\Http\RedirectResponse;

/**
 * Handles cancellation of pending team invitations from the Lunar admin panel.
 */
class CancelInvitationController extends Controller
{
    /**
     * Delete the specified customer invitation.
     *
     * @param CustomerInvitation $invitation The invitation to cancel.
     * @return RedirectResponse
     */
    public function __invoke(CustomerInvitation $invitation): RedirectResponse
    {
        $invitation->delete();

        return back();
    }
}
