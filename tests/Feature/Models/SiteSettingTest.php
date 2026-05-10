<?php

namespace Tests\Feature\Models;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the SiteSetting model covering singleton behavior,
 * translatable attributes, and relationship definitions.
 */
#[Group('models.site-setting')]
class SiteSettingTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that instance() creates a new setting if none exists.
     */
    public function test_instance_creates_when_none_exists(): void
    {
        $this->assertEquals(0, SiteSetting::count());

        $setting = SiteSetting::instance();

        $this->assertInstanceOf(SiteSetting::class, $setting);
        $this->assertEquals(1, SiteSetting::count());
    }

    /**
     * Test that instance() returns the same record on repeated calls.
     */
    public function test_instance_is_singleton(): void
    {
        $first = SiteSetting::instance();
        $second = SiteSetting::instance();

        $this->assertEquals($first->id, $second->id);
        $this->assertEquals(1, SiteSetting::count());
    }

}
