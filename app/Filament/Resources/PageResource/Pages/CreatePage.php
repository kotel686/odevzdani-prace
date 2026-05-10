<?php

namespace App\Filament\Resources\PageResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\CreateRecord\Concerns\Translatable;
use Z3d0X\FilamentFabricator\Resources\PageResource\Pages\CreatePage as FabricatorCreatePage;

/**
 * Class CreatePage
 * Handles the creation of a new Fabricator page with translation support.
 */
class CreatePage extends FabricatorCreatePage
{
    use Translatable;

    /**
     * Get the header actions available on the page.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
            ...parent::getHeaderActions(),
        ];
    }
}