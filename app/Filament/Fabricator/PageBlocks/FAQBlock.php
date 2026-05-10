<?php

namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

class FAQBlock extends PageBlock
{
    public static function getBlockSchema(): Block
    {
        return Block::make('f-a-q')
            ->label(__('blocks.faq.label'))
            ->schema([
                Group::make()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('blocks.faq.title'))
                            ->default(__('blocks.faq.title'))
                            ->required(),
                        TextInput::make('subtitle')
                            ->label(__('blocks.faq.subtitle')),
                    ]),
                Repeater::make('items')
                    ->label(__('blocks.faq.items'))
                    ->minItems(1)
                    ->schema([
                        TextInput::make('question')->label(__('blocks.faq.question'))->required(),
                        Textarea::make('answer')->label(__('blocks.faq.answer'))->required(),
                    ]),
            ]);
    }

    public static function mutateData(array $data): array
    {
        return $data;
    }
}
