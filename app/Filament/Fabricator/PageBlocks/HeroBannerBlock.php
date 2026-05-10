<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Arr;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class HeroBannerBlock extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('hero-banner')
            ->label(__('blocks.hero_banner.label'))
            ->schema([
                Grid::make(2)
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                TextInput::make('title')
                                    ->label(__('blocks.hero_banner.title'))
                                    ->required(),
                                TextInput::make('title_highlight')
                                    ->label(__('blocks.hero_banner.title_highlight')),
                                Textarea::make('subtitle')
                                    ->label(__('blocks.hero_banner.subtitle'))
                                    ->required(),
                                Repeater::make('features')
                                    ->label(__('blocks.hero_banner.features.label'))
                                    ->schema([
                                        TextInput::make('text')
                                            ->label(__('blocks.hero_banner.features.text'))
                                            ->required(),
                                    ])
                                    ->collapsible(),
                            ]),
                        Grid::make(1)
                            ->schema([
                                FileUpload::make('image')
                                    ->label(__('blocks.hero_banner.image'))
                                    ->image()
                                    ->required()
                                    ->directory('hero-images')
                                    ->visibility('public'),
                                TextInput::make('badge_text')
                                    ->label(__('blocks.hero_banner.badge_text')),
                            ]),
                    ]),
                Section::make(__('blocks.hero_banner.buttons.label'))
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('primary_button_text')
                                ->label(__('blocks.hero_banner.buttons.primary_text'))
                                ->required(),
                            TextInput::make('primary_button_url')
                                ->label(__('blocks.hero_banner.buttons.primary_url'))
                                ->required(),
                        ]),
                        Grid::make(2)->schema([
                            TextInput::make('secondary_button_text')
                                ->label(__('blocks.hero_banner.buttons.secondary_text')),
                            TextInput::make('secondary_button_url')
                                ->label(__('blocks.hero_banner.buttons.secondary_url')),
                        ]),
                    ])->collapsible(),
            ]);
    }

    public static function mutateData(array $data): array
    {
        if (isset($data['image']) && is_array($data['image'])) {
            $data['image'] = Arr::first($data['image']);
        }
        return $data;
    }
}
