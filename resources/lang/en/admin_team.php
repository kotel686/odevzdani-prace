<?php

/**
 * Translations for the Lunar admin panel Team Members relation manager.
 *
 * @return array<string, string|array<string, string>>
 */
return [
    'tab_title' => 'Team Members',
    'default_team_name' => 'Team',

    'fields' => [
        'name' => 'Name',
        'email' => 'Email',
        'role' => 'Role',
        'user' => 'User',
        'joined_at' => 'Joined',
        'invited_at' => 'Invited',
        'actions' => 'Actions',
    ],

    'roles' => [
        'admin' => 'Administrator',
        'member' => 'Member',
    ],

    'actions' => [
        'invite' => 'Invite by Email',
        'attach_existing' => 'Add Existing User',
        'change_role' => 'Change Role',
        'remove' => 'Remove',
        'remove_selected' => 'Remove Selected',
        'cancel_invitation' => 'Cancel',
    ],

    'notifications' => [
        'invitation_sent' => 'Invitation email sent successfully.',
        'member_added' => 'Member added to team.',
        'role_updated' => 'Member role updated.',
        'member_removed' => 'Member removed from team.',
        'members_removed' => 'Selected members removed.',
        'invitation_cancelled' => 'Invitation cancelled.',
    ],

    'validation' => [
        'already_member' => 'This user is already a team member.',
        'already_invited' => 'An invitation has already been sent to this email.',
    ],

    'confirmations' => [
        'remove_heading' => 'Remove Team Member',
        'remove_description' => 'Are you sure you want to remove this member from the team? They will lose access to this customer account.',
        'cancel_invitation' => 'Are you sure you want to cancel this invitation?',
    ],

    'pending_invitations' => 'Pending Invitations',

    'empty' => [
        'heading' => 'No team members',
        'description' => 'This customer has no team members yet. Invite someone by email or add an existing user.',
    ],
];
