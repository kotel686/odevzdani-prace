<?php

namespace App\View\Components\Layout;

use App\Models\SiteSetting;
use Illuminate\View\Component;
use Illuminate\View\View;
use Z3d0X\FilamentFabricator\Facades\FilamentFabricator;

/**
 * Renders the site footer from the global SiteSetting record.
 *
 * Processes internal Fabricator page references into resolved URLs
 * so that the Blade template only deals with clean data.
 */
class Footer extends Component
{
    /**
     * The processed footer data array ready for the view.
     *
     * @var array<string, mixed>
     */
    public array $data;

    public function __construct()
    {
        /** @var SiteSetting|null $settings */
        $settings = SiteSetting::first();

        $this->data = $this->processLinks($settings?->footer_data ?? []);
    }

    /**
     * Iterates through footer data to convert internal page IDs into URLs.
     *
     * @param  array<string, mixed>  $data  The raw footer data from the SiteSetting model.
     * @return array<string, mixed>
     */
    protected function processLinks(array $data): array
    {
        if (isset($data['menus'])) {
            foreach ($data['menus'] as &$menu) {
                foreach ($menu['links'] as &$link) {
                    $link['resolved_url'] = $this->resolveUrl($link);
                }
            }
        }

        if (isset($data['legal_links'])) {
            foreach ($data['legal_links'] as &$link) {
                $link['resolved_url'] = $this->resolveUrl($link);
            }
        }

        return $data;
    }

    /**
     * Resolves a link array to its final URL.
     *
     * @param  array<string, mixed>  $link  A link entry with 'type', 'page_id', and/or 'url' keys.
     */
    protected function resolveUrl(array $link): ?string
    {
        if (($link['type'] ?? '') === 'internal' && isset($link['page_id'])) {
            return FilamentFabricator::getPageUrlFromId($link['page_id']);
        }

        return $link['url'] ?? '#';
    }

    /**
     * Render the footer component view.
     */
    public function render(): View
    {
        return view('components.layout.footer', [
            'data' => $this->data,
        ]);
    }
}
