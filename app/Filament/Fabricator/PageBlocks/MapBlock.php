<?php

namespace App\Filament\Fabricator\PageBlocks;

use Dotswan\MapPicker\Fields\Map;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

/**
 * Class MapBlock
 *
 * Defines the map block for Filament Fabricator, utilizing an interactive 
 * map picker to assign geolocation coordinates to physical stores.
 */
class MapBlock extends PageBlock
{
    /**
     * Retrieves the form schema for the map block.
     *
     * @return Block The configured Filament form block.
     */
    public static function getBlockSchema(): Block
    {
        return Block::make('map')
            ->label(__('blocks.map.label'))
            ->schema([
                TextInput::make('title')
                    ->label(__('blocks.map.title'))
                    ->default('Naše pobočky')
                    ->required(),

                Textarea::make('subtitle')
                    ->label(__('blocks.map.subtitle'))
                    ->default('Navštivte jednu z našich poboček pro osobní konzultaci, prohlídku produktů nebo servisní služby.')
                    ->required(),

                Repeater::make('stores')
                    ->label(__('blocks.map.stores'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('blocks.map.store_name'))
                            ->required(),

                        Textarea::make('address')
                            ->label(__('blocks.map.address'))
                            ->required(),

                        TextInput::make('phone')
                            ->label(__('blocks.map.phone'))
                            ->tel()
                            ->nullable(),

                        Map::make('location')
                            ->label(__('blocks.map.location'))
                            ->tilesUrl("https://tile.openstreetmap.de/{z}/{x}/{y}.png")
                            ->columnSpanFull()
                            ->defaultLocation(latitude: 50.0755, longitude: 14.4378)
                            ->draggable()
                            ->clickable(true)
                            ->showFullscreenControl(true)
                            ->showZoomControl(true)
                            ->showMarker(),

                        Textarea::make('opening_hours')
                            ->label(__('blocks.map.opening_hours'))
                            ->default('Po-Pá: 9:00-17:00, So-Ne: Zavřeno')
                            ->nullable(),

                        Toggle::make('isMainStore')
                            ->label(__('blocks.map.is_main_store'))
                            ->default(false),
                    ])
                    ->minItems(1)
                    ->maxItems(20)
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                    ->columnSpanFull(),
            ]);
    }

    /**
     * Mutates the block data before it is saved or passed to the view.
     * Extracts latitude and longitude from the visual map picker array.
     *
     * @param array $data The raw submitted data from the form.
     * @return array The structured data ready for the Blade component.
     */
    public static function mutateData(array $data): array
    {
        $stores = collect($data['stores'] ?? [])->map(function ($item) {
            if (is_string($item)) {
                $item = json_decode($item, true) ?? [];
            }

            return [
                'id' => uniqid(),
                'name' => $item['name'] ?? '',
                'address' => $item['address'] ?? '',
                'phone' => $item['phone'] ?? '',
                // The map picker returns an array containing lat and lng
                'lat' => (float) ($item['location']['lat'] ?? 0),
                'lng' => (float) ($item['location']['lng'] ?? 0),
                'opening_hours' => $item['opening_hours'] ?? '',
                'isMainStore' => $item['isMainStore'] ?? false,
            ];
        })->filter()->toArray();

        return [
            'title' => $data['title'] ?? 'Naše pobočky',
            'subtitle' => $data['subtitle'] ?? 'Navštivte jednu z našich poboček pro osobní konzultaci, prohlídku produktů nebo servisní služby.',
            'stores' => $stores,
        ];
    }
}