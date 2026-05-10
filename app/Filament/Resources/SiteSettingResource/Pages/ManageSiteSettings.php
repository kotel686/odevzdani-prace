<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;

/**
 * Singleton Manage page for Site Settings.
 *
 * Replaces the standard List/Create/Edit flow. Exactly one
 * SiteSetting row may exist; the "Create" action is hidden once
 * the record has been created.
 */
class ManageSiteSettings extends ManageRecords
{
    /**
     * The resource the page is associated with.
     */
    protected static string $resource = SiteSettingResource::class;

    /**
     * Define header actions, showing a "Setup" button only when no record exists.
     *
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label(__('site_setting.setup_action'))
                ->visible(fn (): bool => SiteSetting::count() === 0),
        ];
    }
}
