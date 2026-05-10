<?php

namespace Tests\Feature\Models;

use App\Models\CampaignBanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the CampaignBanner model covering scopes,
 * single-active enforcement, and date-based filtering.
 */
#[Group('models.campaign-banner')]
class CampaignBannerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that the active scope returns only active banners.
     */
    public function test_active_scope_filters_active_banners(): void
    {
        CampaignBanner::create([
            'title' => 'Active',
            'is_active' => true,
            'background_color' => '#000',
            'text_color' => '#fff',
            'ends_at' => now()->addDays(7),
        ]);

        CampaignBanner::create([
            'title' => 'Inactive',
            'is_active' => false,
            'background_color' => '#000',
            'text_color' => '#fff',
            'ends_at' => now()->addDays(7),
        ]);

        $active = CampaignBanner::active()->get();

        $this->assertCount(1, $active);
        $this->assertEquals('Active', $active->first()->title);
    }

    /**
     * Test that the running scope returns active banners within their time window.
     */
    public function test_running_scope_returns_current_banners(): void
    {
        CampaignBanner::create([
            'title' => 'Running',
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(7),
            'background_color' => '#000',
            'text_color' => '#fff',
        ]);

        CampaignBanner::create([
            'title' => 'Expired',
            'is_active' => false,
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDay(),
            'background_color' => '#000',
            'text_color' => '#fff',
        ]);

        $running = CampaignBanner::running()->get();

        $this->assertCount(1, $running);
        $this->assertEquals('Running', $running->first()->title);
    }

    /**
     * Test that the running scope excludes expired banners.
     */
    public function test_running_scope_excludes_expired(): void
    {
        CampaignBanner::create([
            'title' => 'Expired Banner',
            'is_active' => true,
            'starts_at' => now()->subDays(10),
            'ends_at' => now()->subDay(),
            'background_color' => '#000',
            'text_color' => '#fff',
        ]);

        $running = CampaignBanner::running()->get();

        $this->assertCount(0, $running);
    }

    /**
     * Test that the running scope includes banners with null starts_at.
     */
    public function test_running_scope_allows_null_starts_at(): void
    {
        CampaignBanner::create([
            'title' => 'No Start Date',
            'is_active' => true,
            'starts_at' => null,
            'ends_at' => now()->addDays(7),
            'background_color' => '#000',
            'text_color' => '#fff',
        ]);

        $running = CampaignBanner::running()->get();

        $this->assertCount(1, $running);
    }

    /**
     * Test that the running scope excludes future banners.
     */
    public function test_running_scope_excludes_future_banners(): void
    {
        CampaignBanner::create([
            'title' => 'Future Banner',
            'is_active' => true,
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(15),
            'background_color' => '#000',
            'text_color' => '#fff',
        ]);

        $running = CampaignBanner::running()->get();

        $this->assertCount(0, $running);
    }

    /**
     * Test that only one banner can be active at any time (booted hook).
     */
    public function test_single_active_banner_enforcement(): void
    {
        $first = CampaignBanner::create([
            'title' => 'First',
            'is_active' => true,
            'background_color' => '#000',
            'text_color' => '#fff',
            'ends_at' => now()->addDays(7),
        ]);

        $second = CampaignBanner::create([
            'title' => 'Second',
            'is_active' => true,
            'background_color' => '#111',
            'text_color' => '#fff',
            'ends_at' => now()->addDays(14),
        ]);

        $first->refresh();

        $this->assertFalse($first->is_active);
        $this->assertTrue($second->is_active);
        $this->assertEquals(1, CampaignBanner::active()->count());
    }

    /**
     * Test that saving an existing active banner does not deactivate itself.
     */
    public function test_resaving_active_banner_keeps_it_active(): void
    {
        $banner = CampaignBanner::create([
            'title' => 'Persistent',
            'is_active' => true,
            'background_color' => '#000',
            'text_color' => '#fff',
            'ends_at' => now()->addDays(7),
        ]);

        $banner->update(['title' => 'Updated Persistent']);

        $banner->refresh();
        $this->assertTrue($banner->is_active);
    }

}
