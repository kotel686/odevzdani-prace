<?php

/**
 * Translations for the Lunar admin panel Team Members relation manager.
 *
 * @return array<string, string|array<string, string>>
 */
return [
    'tab_title' => 'Členové týmu',
    'default_team_name' => 'Tým',

    'fields' => [
        'name' => 'Jméno',
        'email' => 'E-mail',
        'role' => 'Role',
        'user' => 'Uživatel',
        'joined_at' => 'Přidáno',
        'invited_at' => 'Pozváno',
        'actions' => 'Akce',
    ],

    'roles' => [
        'admin' => 'Administrátor',
        'member' => 'Člen',
    ],

    'actions' => [
        'invite' => 'Pozvat e-mailem',
        'attach_existing' => 'Přidat existujícího uživatele',
        'change_role' => 'Změnit roli',
        'remove' => 'Odebrat',
        'remove_selected' => 'Odebrat vybrané',
        'cancel_invitation' => 'Zrušit',
    ],

    'notifications' => [
        'invitation_sent' => 'Pozvánka byla úspěšně odeslána.',
        'member_added' => 'Člen byl přidán do týmu.',
        'role_updated' => 'Role člena byla aktualizována.',
        'member_removed' => 'Člen byl odebrán z týmu.',
        'members_removed' => 'Vybraní členové byli odebráni.',
        'invitation_cancelled' => 'Pozvánka byla zrušena.',
    ],

    'validation' => [
        'already_member' => 'Tento uživatel je již členem týmu.',
        'already_invited' => 'Na tento e-mail již byla odeslána pozvánka.',
    ],

    'confirmations' => [
        'remove_heading' => 'Odebrat člena týmu',
        'remove_description' => 'Opravdu chcete tohoto člena odebrat z týmu? Ztratí přístup k tomuto zákaznickému účtu.',
        'cancel_invitation' => 'Opravdu chcete zrušit tuto pozvánku?',
    ],

    'pending_invitations' => 'Čekající pozvánky',

    'empty' => [
        'heading' => 'Žádní členové týmu',
        'description' => 'Tento zákazník zatím nemá žádné členy týmu. Pozvěte někoho e-mailem nebo přidejte existujícího uživatele.',
    ],
];
