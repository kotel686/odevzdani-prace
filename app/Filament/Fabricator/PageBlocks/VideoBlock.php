<?php
namespace App\Filament\Fabricator\PageBlocks;

use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Z3d0X\FilamentFabricator\PageBlocks\PageBlock;
use BenSampo\Embed\Rules\EmbeddableUrl;

/**
 * VideoBlock class for Filament Fabricator.
 * Handles the configuration for embedding third-party videos.
 */
class VideoBlock extends PageBlock
{
    /**
     * Define the block schema.
     * * @return Block
     */
    public static function getBlockSchema(): Block
    {
        return Block::make('video')
            ->label(__('blocks.video.label'))
            ->schema([
                TextInput::make('title')
                    ->label(__('blocks.video.title'))
                    ->required(),
                TextInput::make('url')
                    ->label(__('blocks.video.url'))
                    ->helperText(__('blocks.video.url_helper'))
                    ->required()
                    ->url()
                    ->rules([new EmbeddableUrl]),
                RichEditor::make('description')
                    ->label(__('blocks.video.description')),
            ]);
    }

    /**
     * Mutate data before it is sent to the view.
     * * @param array $data
     * @return array
     */
    public static function mutateData(array $data): array
    {
        return $data;
    }
}