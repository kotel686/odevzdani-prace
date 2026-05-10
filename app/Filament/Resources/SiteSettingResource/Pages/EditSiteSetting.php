<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

/**
 * Custom Edit page for Site Settings.
 * * Optimized for a singleton UX where this page acts as the 
 * primary configuration hub for the CMS and Footer.
 */
class EditSiteSetting extends EditRecord
{
    use EditRecord\Concerns\Translatable;
    
    /** @var string The resource class associated with this page */
    protected static string $resource = SiteSettingResource::class;

    /**
     * Configure the header actions for better administrator UX.
     * * @return array<Actions\Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),

            Actions\DeleteAction::make()
                ->icon('heroicon-m-trash'),
        ];
    }

    /**
     * Define the URL the user is redirected to after saving.
     * * @return string
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * Customize the success notification title.
     * * @return string|null
     */
    protected function getSavedNotificationTitle(): ?string
    {
        return __('site_setting.notifications.saved');
    }

    /**
     * Ensure the form remains tidy and focused on large screens.
     * * @return bool
     */
    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }
}