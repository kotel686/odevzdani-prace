<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Pages\ListRecords;

/**
 * Handles redirection logic for the singleton resource.
 */
class ListSiteSettings extends ListRecords
{
    use Translatable;
    protected static string $resource = SiteSettingResource::class;

    /**
     * Redirect users to the Edit page if a record exists, 
     * otherwise to the Create page.
     * * @return void
     */
    public function mount(): void
    {
        $record = SiteSetting::first();

        if ($record) {
            redirect(SiteSettingResource::getUrl('edit', ['record' => $record]));
            return;
        }

        redirect(SiteSettingResource::getUrl('create'));
    }

    
}