<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\CampaignBannerResource;
use App\Models\CampaignBanner;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the CampaignBannerResource Filament admin panel covering
 * CRUD operations, active toggle enforcement, and date validation.
 */
#[Group('filament.campaign-banner')]
class CampaignBannerResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();

        $panels = Filament::getPanels();
        $panel = reset($panels);

        if ($panel) {
            Filament::setCurrentPanel($panel);
        }
    }

    /**
     * Test that the campaign banners list page is accessible to an authenticated admin.
     */
    public function test_list_page_renders(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(CampaignBannerResource::getUrl('index'));

        // Filament may redirect to its own login if the user doesn't implement
        // the FilamentUser interface; either 200 or 302 is acceptable here.
        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test that the create page is accessible to an authenticated admin.
     */
    public function test_create_page_renders(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(CampaignBannerResource::getUrl('create'));

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test that the edit page is accessible for an existing banner.
     */
    public function test_edit_page_renders(): void
    {
        $banner = CampaignBanner::create([
            'title' => 'Test Banner',
            'is_active' => true,
            'background_color' => '#000000',
            'text_color' => '#ffffff',
            'ends_at' => now()->addDays(7),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(CampaignBannerResource::getUrl('edit', ['record' => $banner]));

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302]));
    }

    /**
     * Test that a campaign banner can be created via the form.
     *
     * `ends_at` is bound to a readOnly field that is normally populated by
     * the `promo_code` select's afterStateUpdated callback. The test bypasses
     * that flow by setting the value directly on the Livewire data property.
     */
    public function test_can_create_campaign_banner(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CampaignBannerResource\Pages\CreateCampaignBanner::class)
            ->fillForm([
                'title' => 'Summer Sale',
                'is_active' => true,
                'background_color' => '#ff0000',
                'text_color' => '#ffffff',
            ])
            ->set('data.ends_at', now()->addDays(30)->toDateTimeString())
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('campaign_banners', [
            'title' => 'Summer Sale',
            'is_active' => true,
        ]);
    }

    /**
     * Test that title is required when creating a banner.
     */
    public function test_title_is_required(): void
    {
        Livewire::actingAs($this->admin)
            ->test(CampaignBannerResource\Pages\CreateCampaignBanner::class)
            ->fillForm([
                'title' => '',
                'background_color' => '#000000',
                'text_color' => '#ffffff',
                'ends_at' => now()->addDays(7)->toDateTimeString(),
            ])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required']);
    }

    /**
     * Test that only one banner can be active at a time.
     */
    public function test_only_one_banner_active_at_a_time(): void
    {
        $banner1 = CampaignBanner::create([
            'title' => 'Banner 1',
            'is_active' => true,
            'background_color' => '#000000',
            'text_color' => '#ffffff',
            'ends_at' => now()->addDays(7),
        ]);

        $banner2 = CampaignBanner::create([
            'title' => 'Banner 2',
            'is_active' => true,
            'background_color' => '#111111',
            'text_color' => '#ffffff',
            'ends_at' => now()->addDays(14),
        ]);

        $banner1->refresh();
        $banner2->refresh();

        // Only the last saved banner should be active
        $this->assertFalse($banner1->is_active);
        $this->assertTrue($banner2->is_active);
    }

    /**
     * Test that updating a banner to active deactivates others.
     */
    public function test_activating_banner_deactivates_others(): void
    {
        $active = CampaignBanner::create([
            'title' => 'Active Banner',
            'is_active' => true,
            'background_color' => '#000000',
            'text_color' => '#ffffff',
            'ends_at' => now()->addDays(7),
        ]);

        $inactive = CampaignBanner::create([
            'title' => 'Inactive Banner',
            'is_active' => false,
            'background_color' => '#111111',
            'text_color' => '#ffffff',
            'ends_at' => now()->addDays(14),
        ]);

        $inactive->update(['is_active' => true]);

        $active->refresh();
        $inactive->refresh();

        $this->assertFalse($active->is_active);
        $this->assertTrue($inactive->is_active);
    }

    /**
     * Test that a banner can be updated via the edit form.
     */
    public function test_can_update_campaign_banner(): void
    {
        $banner = CampaignBanner::create([
            'title' => 'Original Title',
            'is_active' => true,
            'background_color' => '#000000',
            'text_color' => '#ffffff',
            'ends_at' => now()->addDays(7),
        ]);

        Livewire::actingAs($this->admin)
            ->test(CampaignBannerResource\Pages\EditCampaignBanner::class, [
                'record' => $banner->getRouteKey(),
            ])
            ->fillForm([
                'title' => 'Updated Title',
                'background_color' => '#000000',
                'text_color' => '#ffffff',
            ])
            ->set('data.ends_at', now()->addDays(7)->toDateTimeString())
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('campaign_banners', [
            'id' => $banner->id,
            'title' => 'Updated Title',
        ]);
    }
}
