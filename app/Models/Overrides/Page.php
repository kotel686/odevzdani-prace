<?php

namespace App\Models\Overrides;

use Spatie\Translatable\HasTranslations;
use Z3d0X\FilamentFabricator\Models\Page as FabricatorPage;

/**
 * Custom Page model that enables Spatie translations for Fabricator.
 */
class Page extends FabricatorPage
{
    use HasTranslations;

    /**
     * The attributes that are translatable.
     *
     * @var array<string>
     */
    public array $translatable = [
        'title',
        'slug',
        'blocks',
    ];

    protected $casts = [
        'blocks' => 'array',
        'title' => 'array',
        'slug' => 'array',
    ];
}