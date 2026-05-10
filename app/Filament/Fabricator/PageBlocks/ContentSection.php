<?php
namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;

/**
 * Class ContentSection
 * Provides a flexible block for long-form text pages like GDPR or Terms.
 */
class ContentSection extends PageBlock
{
    /**
     * Define the schema for the content section.
     * * @return Block
     */
    public static function getBlockSchema(): Block
    {
        return Block::make('content-section')
            ->label(__('blocks.content_section.label'))
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('title')
                            ->label(__('blocks.content_section.title'))
                            ->helperText(__('blocks.content_section.title_helper'))
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, $set) => $set('anchor', \Illuminate\Support\Str::slug($state))),

                        TextInput::make('anchor')
                            ->label(__('blocks.content_section.anchor'))
                            ->placeholder('e.g. data-processing')
                            ->helperText(__('blocks.content_section.anchor_helper')),

                        RichEditor::make('content')
                            ->label(__('blocks.content_section.content'))
                            ->toolbarButtons([
                                'attachFiles', 'blockquote', 'bold', 'bulletList', 'codeBlock',
                                'h2', 'h3', 'italic', 'link', 'orderedList', 'redo', 'strike', 'undo',
                            ])
                            ->required()
                            ->columnSpanFull(),
                    ])->columns(2),

                Section::make(__('blocks.content_section.settings'))
                    ->schema([
                        Toggle::make('is_contained')
                            ->label(__('blocks.content_section.is_contained'))
                            ->default(true),
                        
                        TextInput::make('custom_class')
                            ->label(__('blocks.content_section.custom_class')),
                    ])->columns(2)->collapsible(),
            ]);
    }

    /**
     * Mutate data before rendering.
     * * @param array $data
     * @return array
     */
    public static function mutateData(array $data): array
    {
        return $data;
    }
}