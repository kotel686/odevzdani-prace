<?php

namespace App\Pipelines\CartLine;

use Closure;
use Lunar\DataTypes\Price;
use Lunar\Exceptions\MissingCurrencyPriceException;
use Lunar\Facades\Pricing;
use Lunar\Models\CartLine;
use Lunar\Models\Currency;
use Spatie\LaravelBlink\BlinkFacade as Blink;

/**
 * Replaces Lunar's default GetUnitPrice pipeline to support automatic
 * currency conversion via exchange rates.
 *
 * When a product variant has no price defined in the cart's currency,
 * the pipeline falls back to the default currency price and converts
 * it using the target currency's exchange_rate field.
 */
class GetUnitPriceWithExchangeRate
{
    /**
     * Calculate the unit price for a cart line, with exchange rate fallback.
     *
     * @param CartLine $cartLine The cart line being calculated.
     * @param Closure  $next     The next pipeline step.
     * @return mixed
     */
    public function handle(CartLine $cartLine, Closure $next): mixed
    {
        $purchasable = $cartLine->purchasable;
        $cart = $cartLine->cart;

        $customerGroups = $this->resolveCustomerGroups($cart);

        $cartCurrency = Blink::once('currency_'.$cart->currency_id, function () use ($cart) {
            return $cart->currency;
        });

        try {
            $priceResponse = Pricing::currency($cartCurrency)
                ->qty($cartLine->quantity)
                ->customerGroups($customerGroups)
                ->for($purchasable)
                ->get();

            $cartLine->unitPrice = new Price(
                $priceResponse->matched->price->value,
                $cartCurrency,
                $purchasable->getUnitQuantity()
            );
        } catch (MissingCurrencyPriceException) {
            $cartLine->unitPrice = $this->convertFromDefaultCurrency(
                $purchasable,
                $cartCurrency,
                $cartLine->quantity,
                $customerGroups,
            );
        }

        return $next($cartLine);
    }

    /**
     * Resolve the customer groups for pricing from the cart.
     *
     * @param \Lunar\Models\Cart $cart The current cart.
     * @return \Illuminate\Support\Collection|null
     */
    private function resolveCustomerGroups($cart)
    {
        if ($customer = $cart->customer) {
            return $customer->customerGroups;
        }

        return $cart->user?->customers->pluck('customerGroups')->flatten();
    }

    /**
     * Fetch the price in the default currency and convert using the exchange rate.
     *
     * @param mixed                                  $purchasable    The purchasable model.
     * @param Currency                               $targetCurrency The target currency.
     * @param int                                    $quantity       The line quantity.
     * @param \Illuminate\Support\Collection|null    $customerGroups Customer groups for pricing.
     * @return Price
     *
     * @throws MissingCurrencyPriceException If no price exists even in the default currency.
     */
    private function convertFromDefaultCurrency(
        $purchasable,
        Currency $targetCurrency,
        int $quantity,
        $customerGroups,
    ): Price {
        $defaultCurrency = Blink::once('default_currency', function () {
            return Currency::getDefault();
        });

        $priceResponse = Pricing::currency($defaultCurrency)
            ->qty($quantity)
            ->customerGroups($customerGroups)
            ->for($purchasable)
            ->get();

        $baseValue = $priceResponse->matched->price->value;
        $exchangeRate = $targetCurrency->exchange_rate ?: 1;

        $convertedValue = (int) round($baseValue * $exchangeRate);

        return new Price(
            $convertedValue,
            $targetCurrency,
            $purchasable->getUnitQuantity()
        );
    }
}
