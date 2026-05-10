<?php

namespace App\Filament\Resources\CampaignBannerResource\Pages;

use App\Filament\Resources\CampaignBannerResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCampaignBanners extends ListRecords
{
    protected static string $resource = CampaignBannerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
