<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Components\AddToCart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Lunar\Facades\CartSession;
use Lunar\Models\Currency;
use Lunar\Models\Language;
use Lunar\Models\Price;
use Lunar\Models\Product;
use Lunar\Models\ProductVariant;
use Lunar\Models\TaxClass;
use Lunar\Models\TaxZone;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Feature tests for the AddToCart Livewire component covering quantity
 * management, stock validation, and cart event dispatching.
 */
#[Group('livewire.components.add-to-cart')]
class AddToCartTest extends TestCase
{
    use RefreshDatabase;

    private Currency $currency;

    protected function setUp(): void
    {
        parent::setUp();

        Language::factory()->create(['default' => true, 'code' => 'en']);
        TaxClass::factory()->create(['default' => true]);
        TaxZone::factory()->create(['default' => true]);

        $this->currency = Currency::factory()->create([
            'code' => 'GBP',
            'default' => true,
            'enabled' => true,
            'exchange_rate' => 1,
        ]);
    }

    /**
     * Test that the component mounts with default quantity of 1.
     */
    public function test_mounts_with_default_quantity(): void
    {
        $variant = $this->createVariant(10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->assertSet('quantity', 1);
    }

    /**
     * Test that incrementing the quantity increases the value by 1.
     */
    public function test_increment_quantity(): void
    {
        $variant = $this->createVariant(10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->assertSet('quantity', 1)
            ->call('incrementQuantity')
            ->assertSet('quantity', 2)
            ->call('incrementQuantity')
            ->assertSet('quantity', 3);
    }

    /**
     * Test that decrementing the quantity decreases the value by 1.
     */
    public function test_decrement_quantity(): void
    {
        $variant = $this->createVariant(10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 3)
            ->call('decrementQuantity')
            ->assertSet('quantity', 2);
    }

    /**
     * Test that the quantity cannot go below 1.
     */
    public function test_quantity_cannot_go_below_one(): void
    {
        $variant = $this->createVariant(10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->assertSet('quantity', 1)
            ->call('decrementQuantity')
            ->assertSet('quantity', 1);
    }

    /**
     * Test that adding to cart dispatches the add-to-cart event.
     */
    public function test_add_to_cart_dispatches_event(): void
    {
        $variant = $this->createVariant(10);

        CartSession::shouldReceive('manager->add')->once()->withAnyArgs();

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->call('addToCart')
            ->assertDispatched('add-to-cart');
    }

    /**
     * Test that adding to cart with quantity exceeding stock shows error.
     */
    public function test_add_to_cart_rejects_when_exceeds_stock(): void
    {
        $variant = $this->createVariant(3);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 5)
            ->call('addToCart')
            ->assertHasErrors(['quantity']);
    }

    /**
     * Test that validation rejects quantity below 1.
     */
    public function test_validation_rejects_zero_quantity(): void
    {
        $variant = $this->createVariant(10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 0)
            ->call('addToCart')
            ->assertHasErrors(['quantity']);
    }

    /**
     * Test that validation rejects non-numeric quantity.
     */
    public function test_validation_rejects_non_numeric_quantity(): void
    {
        $variant = $this->createVariant(10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 'abc')
            ->call('addToCart')
            ->assertHasErrors(['quantity']);
    }

    /**
     * Test that mount sets the quantity to the variant's min_quantity.
     */
    public function test_mount_respects_variant_min_quantity(): void
    {
        $variant = $this->createVariant(stock: 100, minQuantity: 10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->assertSet('quantity', 10);
    }

    /**
     * Test that decrementQuantity does not go below the variant's min_quantity.
     */
    public function test_decrement_quantity_respects_variant_min_quantity(): void
    {
        $variant = $this->createVariant(stock: 100, minQuantity: 10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->assertSet('quantity', 10)
            ->call('decrementQuantity')
            ->assertSet('quantity', 10);
    }

    /**
     * Test that validation rejects quantities below the variant's min_quantity.
     */
    public function test_validation_rejects_quantity_below_min_quantity(): void
    {
        $variant = $this->createVariant(stock: 100, minQuantity: 10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 5)
            ->call('addToCart')
            ->assertHasErrors(['quantity']);
    }

    /**
     * Test that incrementing steps by the variant's min_quantity.
     */
    public function test_increment_steps_by_min_quantity(): void
    {
        $variant = $this->createVariant(stock: 100, minQuantity: 10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->assertSet('quantity', 10)
            ->call('incrementQuantity')
            ->assertSet('quantity', 20)
            ->call('incrementQuantity')
            ->assertSet('quantity', 30);
    }

    /**
     * Test that decrementing steps by the variant's min_quantity.
     */
    public function test_decrement_steps_by_min_quantity(): void
    {
        $variant = $this->createVariant(stock: 100, minQuantity: 10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 30)
            ->call('decrementQuantity')
            ->assertSet('quantity', 20)
            ->call('decrementQuantity')
            ->assertSet('quantity', 10);
    }

    /**
     * Test that validation rejects quantities that are not multiples
     * of the variant's min_quantity.
     */
    public function test_validation_rejects_non_multiple_of_min_quantity(): void
    {
        $variant = $this->createVariant(stock: 100, minQuantity: 10);

        Livewire::test(AddToCart::class, ['purchasable' => $variant])
            ->set('quantity', 29)
            ->call('addToCart')
            ->assertHasErrors(['quantity']);
    }

    /**
     * Helper to create a product variant with specific stock.
     *
     * @param  int  $stock  The stock quantity.
     * @param  int  $minQuantity  The minimum quantity enforced by the variant.
     * @return ProductVariant
     */
    private function createVariant(int $stock, int $minQuantity = 1): ProductVariant
    {
        $variant = ProductVariant::factory()
            ->for(Product::factory())
            ->create([
                'stock' => $stock,
                'min_quantity' => $minQuantity,
            ]);

        $variant->prices()->create(
            Price::factory()->make([
                'currency_id' => $this->currency->id,
                'price' => 2500,
                'min_quantity' => 1,
            ])->getAttributes()
        );

        return $variant;
    }
}
