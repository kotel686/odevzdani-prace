<?php

namespace Tests\Feature\Livewire;

use App\Livewire\Components\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Livewire\Livewire;
use Lunar\Base\ValueObjects\Cart\TaxBreakdown;
use Lunar\Base\ValueObjects\Cart\TaxBreakdownAmount;
use Lunar\DataTypes\Price as PriceDataType;
use Lunar\Exceptions\CartLineIdMismatchException;
use Lunar\Facades\CartSession;
use Lunar\Facades\Discounts;
use Lunar\Models\Cart as CartModel;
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
 * Feature tests for the Cart Livewire component covering add/remove/update
 * operations, coupon handling, stock validation, and currency error recovery.
 */
#[Group('livewire.components.cart')]
class CartTest extends TestCase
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
     * Test that the cart component mounts correctly with an empty cart.
     */
    public function test_component_mounts_with_empty_cart(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->assertViewIs('livewire.components.cart')
            ->assertSet('lines', [])
            ->assertSet('couponCode', '')
            ->assertSet('linesVisible', false);
    }

    /**
     * Test that removing a cart line calls CartSession::remove.
     */
    public function test_remove_line_from_cart(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);
        CartSession::shouldReceive('remove')->once()->with(1);

        Livewire::test(Cart::class)
            ->call('removeLine', 1)
            ->assertDispatched('cartUpdated');
    }

    /**
     * Test that removing a stale cart line does not crash the component.
     * When the line id no longer belongs to the session cart, Lunar throws
     * CartLineIdMismatchException. The component should catch it, resync
     * the lines, and avoid a 500 error.
     */
    public function test_remove_line_handles_id_mismatch_gracefully(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);
        CartSession::shouldReceive('remove')
            ->once()
            ->with(7)
            ->andThrow(new CartLineIdMismatchException);

        Livewire::test(Cart::class)
            ->call('removeLine', 7)
            ->assertHasNoErrors()
            ->assertNotDispatched('cartUpdated');
    }

    /**
     * Test that applying an empty coupon code shows an error message.
     */
    public function test_apply_empty_coupon_shows_error(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->set('couponCode', '')
            ->call('applyCoupon')
            ->assertSet('couponError', __('cart.messages.enter_code'));
    }

    /**
     * Test that applying an invalid coupon code shows the invalid code message.
     */
    public function test_apply_invalid_coupon_shows_error(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);
        Discounts::shouldReceive('validateCoupon')->with('BADCODE')->andReturn(false);

        Livewire::test(Cart::class)
            ->set('couponCode', 'BADCODE')
            ->call('applyCoupon')
            ->assertSet('couponError', __('cart.messages.invalid_code'));
    }

   /**
     * Test that removing a coupon clears the cart's coupon_code field.
     */
    public function test_remove_coupon_clears_code(): void
    {
        $cart = CartModel::factory()->create([
            'currency_id' => $this->currency->id,
            'coupon_code' => 'TESTCODE',
        ]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);
        Discounts::shouldReceive('resetDiscounts')->once();
        
        Discounts::shouldReceive('apply')->zeroOrMoreTimes()->andReturnUsing(fn ($cart) => $cart);

        Livewire::test(Cart::class)
            ->call('removeCoupon')
            ->assertSet('couponCode', '')
            ->assertSet('couponMessage', __('cart.messages.removed'))
            ->assertDispatched('cartUpdated');
    }
    /**
     * Test that the cart drawer renders each VAT breakdown row so customers
     * see a legally-compliant breakdown of the tax included in their total.
     */
    public function test_cart_drawer_renders_tax_breakdown_rows(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        $cart->taxBreakdown = new TaxBreakdown(new Collection([
            new TaxBreakdownAmount(
                price: new PriceDataType(200, $this->currency, 1),
                identifier: 'VAT',
                description: 'VAT (20%)',
                percentage: 20,
            ),
        ]));

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->assertSee('VAT (20%)')
            ->assertSee('£2.00');
    }

    /**
     * Test that the cart drawer visibility toggles on the add-to-cart event.
     */
    public function test_standalone_add_to_cart_event_opens_drawer(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->assertSet('linesVisible', false)
            ->dispatch('add-to-cart')
            ->assertSet('linesVisible', true);
    }

 /**
     * Test that quantity validation rejects values below 1.
     */
    public function test_update_lines_validates_minimum_quantity(): void
    {
        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->set('lines', [[
                'id' => 1,
                'quantity' => 0,
                'identifier' => 'TEST-SKU',
                'description' => 'Test Product',
                'thumbnail' => '', 
                'option' => '',   
                'options' => '',
                'sub_total' => '£0.00',
                'unit_price' => '£0.00',
            ]])
            ->call('updateLines')
            ->assertHasErrors(['lines.0.quantity']);
    }

    /**
     * Test that update_lines rejects a quantity below the variant's min_quantity.
     */
    public function test_update_lines_rejects_quantity_below_variant_min_quantity(): void
    {
        $variant = $this->createVariantWithStock(stock: 100, minQuantity: 10);

        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->lines()->create([
            'purchasable_type' => $variant->getMorphClass(),
            'purchasable_id' => $variant->id,
            'quantity' => 10,
        ]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->assertSet('lines.0.min_quantity', 10)
            ->set('lines.0.quantity', 5)
            ->call('updateLines')
            ->assertHasErrors(['lines.0.quantity']);
    }

    /**
     * Test that update_lines accepts quantities at or above the variant's min_quantity.
     */
    public function test_update_lines_passes_at_variant_min_quantity(): void
    {
        $variant = $this->createVariantWithStock(stock: 100, minQuantity: 10);

        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->lines()->create([
            'purchasable_type' => $variant->getMorphClass(),
            'purchasable_id' => $variant->id,
            'quantity' => 10,
        ]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);
        CartSession::shouldReceive('updateLines')->andReturn($cart);
        Discounts::shouldReceive('resetDiscounts')->zeroOrMoreTimes();
        Discounts::shouldReceive('apply')->zeroOrMoreTimes()->andReturnUsing(fn ($cart) => $cart);

        Livewire::test(Cart::class)
            ->set('lines.0.quantity', 10)
            ->call('updateLines')
            ->assertHasNoErrors();
    }

    /**
     * Test that update_lines rejects quantities that are not a multiple
     * of the variant's min_quantity (Lunar enforces increments of min).
     */
    public function test_update_lines_rejects_quantity_not_multiple_of_min_quantity(): void
    {
        $variant = $this->createVariantWithStock(stock: 100, minQuantity: 10);

        $cart = CartModel::factory()->create(['currency_id' => $this->currency->id]);
        $cart->lines()->create([
            'purchasable_type' => $variant->getMorphClass(),
            'purchasable_id' => $variant->id,
            'quantity' => 20,
        ]);
        $cart->calculate();

        CartSession::shouldReceive('current')->andReturn($cart);

        Livewire::test(Cart::class)
            ->set('lines.0.quantity', 29)
            ->call('updateLines')
            ->assertHasErrors(['lines.0.quantity']);
    }

    /**
     * Helper to create a product variant with a specific stock level.
     *
     * @param  int  $stock  The stock quantity for the variant.
     * @param  int  $minQuantity  The minimum quantity enforced by the variant.
     * @return ProductVariant
     */
    private function createVariantWithStock(int $stock, int $minQuantity = 1): ProductVariant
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
                'price' => 1000,
                'min_quantity' => 1,
            ])->getAttributes()
        );

        return $variant;
    }
}
