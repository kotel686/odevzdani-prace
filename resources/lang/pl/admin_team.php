<?php

/**
 * Translations for the Lunar admin panel Team Members relation manager.
 *
 * @return array<string, string|array<string, string>>
 */
return [
    'tab_title' => 'Członkowie zespołu',
    'default_team_name' => 'Zespół',

    'fields' => [
        'name' => 'Imię',
        'email' => 'E-mail',
        'role' => 'Rola',
        'user' => 'Użytkownik',
        'joined_at' => 'Dołączył',
        'invited_at' => 'Zaproszono',
        'actions' => 'Akcje',
    ],

    'roles' => [
        'admin' => 'Administrator',
        'member' => 'Członek',
    ],

    'actions' => [
        'invite' => 'Zaproś e-mailem',
        'attach_existing' => 'Dodaj istniejącego użytkownika',
        'change_role' => 'Zmień rolę',
        'remove' => 'Usuń',
        'remove_selected' => 'Usuń zaznaczonych',
        'cancel_invitation' => 'Anuluj',
    ],

    'notifications' => [
        'invitation_sent' => 'Zaproszenie zostało pomyślnie wysłane.',
        'member_added' => 'Członek został dodany do zespołu.',
        'role_updated' => 'Rola członka została zaktualizowana.',
        'member_removed' => 'Członek został usunięty z zespołu.',
        'members_removed' => 'Wybrani członkowie zostali usunięci.',
        'invitation_cancelled' => 'Zaproszenie zostało anulowane.',
    ],

    'validation' => [
        'already_member' => 'Ten użytkownik jest już członkiem zespołu.',
        'already_invited' => 'Na ten adres e-mail już zostało wysłane zaproszenie.',
    ],

    'confirmations' => [
        'remove_heading' => 'Usuń członka zespołu',
        'remove_description' => 'Czy na pewno chcesz usunąć tego członka z zespołu? Straci dostęp do tego konta klienta.',
        'cancel_invitation' => 'Czy na pewno chcesz anulować to zaproszenie?',
    ],

    'pending_invitations' => 'Oczekujące zaproszenia',

    'empty' => [
        'heading' => 'Brak członków zespołu',
        'description' => 'Ten klient nie ma jeszcze żadnych członków zespołu. Zaproś kogoś e-mailem lub dodaj istniejącego użytkownika.',
    ],
];
