<?php

namespace App\View\Components;

use App\Models\CampaignBanner;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Renders the active campaign countdown banner above the site navigation.
 */
class TopBanner extends Component
{
    public ?CampaignBanner $banner;

    public function __construct()
    {
        $this->banner = CampaignBanner::running()->first();
    }

    public function render(): ?View
    {
        if (! $this->banner) {
            return null;
        }

        return view('components.top-banner');
    }
}