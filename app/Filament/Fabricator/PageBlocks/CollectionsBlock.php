<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Lunar\Models\Collection;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

/**
 * Class CollectionsBlock
 *
 * Defines the schema and data mutation for the Collections page block.
 */
class CollectionsBlock extends PageBlock
{
    /**
     * Get the block schema for the Filament form.
     *
     * @return Block
     */
    public static function getBlockSchema(): Block
    {
        return Block::make('collections')
            ->label(__('blocks.collections.label'))
            ->schema([
                TextInput::make('title')
                    ->label(__('blocks.collections.title'))
                    ->required(),

                Textarea::make('description')
                    ->label(__('blocks.collections.description'))
                    ->required(),

                Repeater::make('collections')
                    ->label(__('blocks.collections.collections'))
                    ->schema([
                        Select::make('collection_id')
                            ->label(__('blocks.collections.select_collection'))
                            // FIX: Wrapped the query in a closure fn() to prevent the boot-time crash in tests
                            ->options(fn () => Collection::all()->mapWithKeys(
                                fn ($c) => [$c->id => $c->translateAttribute('name')]
                            ))
                            ->required(),

                        FileUpload::make('image')
                            ->label(__('blocks.collections.image'))
                            ->image()
                            ->required(),

                        ColorPicker::make('overlay_color')
                            ->label(__('blocks.collections.overlay_color'))
                            ->nullable()
                            ->columnSpanFull(),

                        Toggle::make('is_large')
                            ->label(__('blocks.collections.is_large'))
                            ->default(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->minItems(1)
                    ->maxItems(10),
            ]);
    }

    /**
     * Mutate the data before rendering the block.
     *
     * @param array $data The raw block data.
     * @return array The mutated block data ready for the view.
     */
    public static function mutateData(array $data): array
    {
        $collections = collect($data['collections'] ?? [])->map(function ($item) {
            if (is_string($item)) {
                $item = json_decode($item, true) ?? [];
            }

            $collection = Collection::find($item['collection_id'] ?? null);

            if (! $collection) {
                return null;
            }

            $url = $collection->urls->firstWhere('default', true);
            $collectionUrl = $url ? $url->slug : null;

            return [
                'id' => $collection->id,
                'name' => $collection->translateAttribute('name'),
                'description' => $collection->translateAttribute('description'),
                'handle' => $collection->handle,
                'url' => $collectionUrl,
                'image' => $item['image'] ?? $collection->getThumbnailImage() ?? asset('images/placeholder.jpg'),
                'overlay_color' => $item['overlay_color'] ?? null,
                'is_large' => $item['is_large'] ?? false,
            ];

        })->filter()->toArray();

        return [
            'title' => $data['title'] ?? '',
            'description' => $data['description'] ?? '',
            'collections' => $collections,
        ];
    }
}