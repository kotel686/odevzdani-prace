<?php

namespace App\Filament\Resources\PageResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord\Concerns\Translatable;
use Z3d0X\FilamentFabricator\Resources\PageResource\Pages\EditPage as FabricatorEditPage;

/**
 * Class EditPage
 * Handles the editing of an existing Fabricator page with translation support.
 */
class EditPage extends FabricatorEditPage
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