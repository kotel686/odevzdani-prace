<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class ReferencesBlock extends PageBlock
{
    /**
     * Define the block schema with permanent header and localized optional sections.
     * * @return Block
     */
    public static function getBlockSchema(): Block
    {
        return Block::make('references')
            ->label(__('blocks.references.label'))
            ->schema([
                Tabs::make('References Configuration')
                    ->tabs([
                        // Tab 1: Header (Always Active)
                        Tabs\Tab::make(__('blocks.references.label'))
                            ->icon('heroicon-o-information-circle')
                            ->schema([
                                Section::make(__('blocks.references.title'))
                                    ->schema([
                                        TextInput::make('title')
                                            ->label(__('blocks.references.title'))
                                            ->default('Reference našich zákazníků')
                                            ->required(),
                                        Textarea::make('subtitle')
                                            ->label(__('blocks.references.subtitle'))
                                            ->default('Přečtěte si, co říkají spokojení zákazníci...')
                                            ->rows(2),
                                    ]),
                            ]),

                        // Tab 2: Statistics
                        Tabs\Tab::make(__('blocks.references.statistics'))
                            ->icon('heroicon-o-presentation-chart-bar')
                            ->schema([
                                Toggle::make('show_statistics')
                                    ->label(__('blocks.references.statistics'))
                                    ->default(true)
                                    ->live(),
                                
                                Repeater::make('statistics')
                                    ->label(__('blocks.references.statistics'))
                                    ->visible(fn ($get) => $get('show_statistics'))
                                    ->schema([
                                        TextInput::make('number')
                                            ->label(__('blocks.references.number'))
                                            ->required(),
                                        TextInput::make('label')
                                            ->label(__('blocks.references.stat_label'))
                                            ->required(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                    ->collapsible()
                                    ->grid(2),
                            ]),

                        // Tab 3: Testimonials
                        Tabs\Tab::make(__('blocks.references.references'))
                            ->icon('heroicon-o-user-group')
                            ->schema([
                                Toggle::make('show_references')
                                    ->label(__('blocks.references.references'))
                                    ->default(true)
                                    ->live(),

                                Repeater::make('references')
                                    ->label(__('blocks.references.references'))
                                    ->visible(fn ($get) => $get('show_references'))
                                    ->schema([
                                        Grid::make(2)->schema([
                                            TextInput::make('company')->label(__('blocks.references.company'))->required(),
                                            TextInput::make('author')->label(__('blocks.references.author'))->required(),
                                            TextInput::make('industry')->label(__('blocks.references.industry')),
                                            TextInput::make('position')->label(__('blocks.references.position')),
                                        ]),
                                        Textarea::make('testimonial')->label(__('blocks.references.testimonial'))->required()->rows(3),
                                        Select::make('rating')
                                            ->label(__('blocks.references.rating'))
                                            ->options([5 => '⭐⭐⭐⭐⭐', 4 => '⭐⭐⭐⭐', 3 => '⭐⭐⭐', 2 => '⭐⭐', 1 => '⭐'])
                                            ->default(5),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['company'] ?? $state['author'] ?? null)
                                    ->collapsible()
                                    ->cloneable(),
                            ]),

                        // Tab 4: Industries
                        Tabs\Tab::make(__('blocks.references.industries'))
                            ->icon('heroicon-o-building-office')
                            ->schema([
                                Toggle::make('show_industries')
                                    ->label(__('blocks.references.industries'))
                                    ->default(true)
                                    ->live(),

                                Repeater::make('industries')
                                    ->label(__('blocks.references.industries'))
                                    ->visible(fn ($get) => $get('show_industries'))
                                    ->schema([
                                        TextInput::make('name')->label(__('blocks.references.industry_name'))->required(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                    ->grid(3),
                            ]),
                    ])->columnSpanFull(),
            ]);
    }

    /**
     * Mutate data before it is passed to the view.
     * * @param array $data
     * @return array
     */
    public static function mutateData(array $data): array
    {
        return $data;
    }
}