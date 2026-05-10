<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Livewire component for switching the application locale.
 */
class LanguageSwitcher extends Component
{
    /**
     * The currently active locale.
     */
    public string $currentLocale;

    /**
     * The list of available locales and their labels.
     *
     * @var array<string, string>
     */
    public array $availableLocales = [
        'cs' => 'Čeština',
        'en' => 'English',
        'pl' => 'Polski',
    ];

    /**
     * Mount the component and set the current locale.
     */
    public function mount(): void
    {
        $this->currentLocale = app()->getLocale();
    }

    /**
     * Switch the application locale and reload the page.
     *
     * @param  string  $locale  The new locale code.
     */
    public function switchLanguage(string $locale): void
    {
        if (array_key_exists($locale, $this->availableLocales)) {
            Session::put('locale', $locale);
            app()->setLocale($locale);

            if ($user = Auth::user()) {
                $user->forceFill(['locale' => $locale])->save();
            }

            // Redirect back to the same page to reload translations
            $this->redirect(request()->header('Referer', '/'), navigate: true);
        }
    }

    /**
     * Render the component view.
     */
    public function render(): View
    {
        return view('livewire.components.language-switcher');
    }
}
