<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateSiteSetting extends CreateRecord
{
    use CreateRecord\Concerns\Translatable;
    protected static string $resource = SiteSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // This adds the language dropdown (CS, EN, PL) to the top right of the form
             Actions\LocaleSwitcher::make(),
        ];
    }
}
