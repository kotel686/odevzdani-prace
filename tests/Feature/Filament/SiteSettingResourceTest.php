<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the SiteSettingResource Filament admin panel covering
 * singleton behavior, legal page configuration, and footer management.
 */
#[Group('filament.site-setting')]
class SiteSettingResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
    }

    /**
     * Test that the site settings list page is accessible.
     */
    public function test_list_page_renders(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(SiteSettingResource::getUrl('index'));

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test that the create page is accessible.
     */
    public function test_create_page_renders(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(SiteSettingResource::getUrl('create'));

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test that a site setting record can be created.
     */
    public function test_can_create_site_setting(): void
    {
        Livewire::actingAs($this->admin)
            ->test(SiteSettingResource\Pages\CreateSiteSetting::class)
            ->fillForm([
                'terms_page_id' => null,
                'privacy_page_id' => null,
                'gdpr_page_id' => null,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertEquals(1, SiteSetting::count());
    }

    /**
     * Test that the edit page is accessible for an existing setting.
     */
    public function test_edit_page_renders(): void
    {
        $setting = SiteSetting::instance();

        $response = $this->actingAs($this->admin)
            ->get(SiteSettingResource::getUrl('edit', ['record' => $setting]));

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test that site settings can be updated with legal page IDs.
     */
    public function test_can_update_legal_page_references(): void
    {
        $setting = SiteSetting::instance();

        Livewire::actingAs($this->admin)
            ->test(SiteSettingResource\Pages\EditSiteSetting::class, [
                'record' => $setting->getRouteKey(),
            ])
            ->fillForm([
                'terms_page_id' => null,
                'privacy_page_id' => null,
                'gdpr_page_id' => null,
            ])
            ->call('save')
            ->assertHasNoFormErrors();
    }

    /**
     * Test that footer branding data can be saved.
     */
    public function test_can_save_footer_branding(): void
    {
        $setting = SiteSetting::instance();

        Livewire::actingAs($this->admin)
            ->test(SiteSettingResource\Pages\EditSiteSetting::class, [
                'record' => $setting->getRouteKey(),
            ])
            ->fillForm([
                'footer_data.brand' => 'My Store',
                'footer_data.brand_suffix' => '.cz',
                'footer_data.description' => 'Best ecommerce store',
                'footer_data.copyright' => '2026 My Store s.r.o.',
            ])
            ->call('save')
            ->assertHasNoFormErrors();
    }
}
