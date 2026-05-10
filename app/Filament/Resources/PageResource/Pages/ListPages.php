<?php

namespace App\Filament\Resources\PageResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords\Concerns\Translatable;
use Z3d0X\FilamentFabricator\Resources\PageResource\Pages\ListPages as FabricatorListPages;

/**
 * Class ListPages
 * Displays the list of Fabricator pages with translation support.
 */
class ListPages extends FabricatorListPages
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