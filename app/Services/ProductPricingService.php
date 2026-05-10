<?php

namespace App\Services;

use Lunar\DataTypes\Price as PriceDataType;
use Lunar\Exceptions\MissingCurrencyPriceException;
use Lunar\Facades\Pricing;
use Lunar\Models\Currency;
use Lunar\Models\CustomerGroup;
use Lunar\Models\ProductVariant;

/**
 * Service responsible for resolving product pricing, determining discounts,
 * and retrieving tax-inclusive values using Lunar's native pricing engine.
 *
 * When a product does not have a price record for the active storefront
 * currency the service falls back to the default currency and converts the
 * amount using exchange rates.  A `isFallback` flag is included so that
 * views can indicate the price was converted.
 */
class ProductPricingService
{
    /**
     * Retrieve and calculate all necessary pricing data for a given product variant.
     * This includes current price, tax-inclusive price, strike-through price, and discount status.
     *
     * When Lunar's Pricing facade returns a price whose currency_id does not
     * match the active currency (Lunar may silently fall back to the default
     * currency), the service treats it as a fallback and converts the amount
     * using exchange rates so the displayed value is correct for the target
     * currency.
     *
     * @param  ProductVariant|null  $variant  The product variant model.
     * @return array<string, mixed> The compiled pricing data.
     */
    public function getPricingData(?ProductVariant $variant): array
    {
        if (! $variant) {
            return $this->emptyPricingData();
        }

        $activeCurrency = app()->bound('activeStorefrontCurrency')
            ? app('activeStorefrontCurrency')
            : Currency::getDefault();

        // First check if the variant actually has a price record for the active currency.
        $hasNativePrice = $variant->prices->contains(function ($price) use ($activeCurrency) {
            return (int) $price->currency_id === (int) $activeCurrency->id;
        });

        if (! $hasNativePrice) {
            return $this->buildFallbackPricingData($variant, $activeCurrency);
        }

        $currentPricing = Pricing::currency($activeCurrency)->for($variant)->get();
        $matchedPriceModel = $currentPricing->matched ?? null;

        if (! $matchedPriceModel) {
            return $this->buildFallbackPricingData($variant, $activeCurrency);
        }

        // Double-check the matched price actually belongs to the active currency.
        // Lunar may silently return a different currency's price.
        if ((int) $matchedPriceModel->currency_id !== (int) $activeCurrency->id) {
            return $this->buildFallbackPricingData($variant, $activeCurrency);
        }

        $currentPrice = $matchedPriceModel->price ?? null;
        $comparePrice = $matchedPriceModel->compare_price ?? null;
        $basePrice = $this->getBasePrice($variant, $activeCurrency);

        $hasGroupDiscount = $currentPrice && $basePrice && $currentPrice->value < $basePrice->value;
        $hasDiscount = $hasGroupDiscount || ($comparePrice && $currentPrice->value < $comparePrice->value);

        $strikeThroughPrice = $hasGroupDiscount ? $basePrice : $comparePrice;

        $priceWithTax = $matchedPriceModel->priceIncTax();

        return [
            'current' => $currentPrice,
            'currentWithTax' => $priceWithTax,
            'strikeThrough' => $strikeThroughPrice,
            'hasDiscount' => $hasDiscount,
            'isFallback' => false,
        ];
    }

    /**
     * Build pricing data by converting from the default currency when no
     * native price exists in the active currency.
     *
     * The conversion uses the target currency's `exchange_rate` column which
     * Lunar stores on each Currency model (e.g. 1.00 for the base currency,
     * 4.25 for PLN if the base is EUR, etc.).
     *
     * @param  ProductVariant  $variant         The product variant model.
     * @param  Currency        $activeCurrency  The currency the user selected.
     * @return array<string, mixed> The fallback pricing data.
     */
    private function buildFallbackPricingData(ProductVariant $variant, Currency $activeCurrency): array
    {
        $defaultCurrency = Currency::getDefault();

        if (! $defaultCurrency || $defaultCurrency->id === $activeCurrency->id) {
            return $this->emptyPricingData();
        }

        try {
            $defaultPricing = Pricing::currency($defaultCurrency)->for($variant)->get();
        } catch (MissingCurrencyPriceException) {
            return $this->emptyPricingData();
        }

        $defaultMatch = $defaultPricing->matched ?? null;

        if (! $defaultMatch) {
            return $this->emptyPricingData();
        }

        $defaultPrice = $defaultMatch->price ?? null;

        if (! $defaultPrice) {
            return $this->emptyPricingData();
        }

        $rate = $activeCurrency->exchange_rate ?: 1;
        $defaultRate = $defaultCurrency->exchange_rate ?: 1;

        $convertedValue = (int) round($defaultPrice->value * ($rate / $defaultRate));
        $convertedPrice = new PriceDataType($convertedValue, $activeCurrency, $defaultPrice->unitQty);

        $convertedWithTax = null;
        $defaultWithTax = $defaultMatch->priceIncTax();

        if ($defaultWithTax) {
            $convertedTaxValue = (int) round($defaultWithTax->value * ($rate / $defaultRate));
            $convertedWithTax = new PriceDataType($convertedTaxValue, $activeCurrency, $defaultWithTax->unitQty);
        }

        return [
            'current' => $convertedPrice,
            'currentWithTax' => $convertedWithTax,
            'strikeThrough' => null,
            'hasDiscount' => false,
            'isFallback' => true,
        ];
    }

    /**
     * Retrieve the base retail price for the variant, ignoring user-specific customer groups.
     * Falls back to the default customer group if a purely global price isn't found.
     *
     * @param  ProductVariant  $variant   The product variant model.
     * @param  Currency        $currency  The active currency model.
     * @return PriceDataType|null The base price data type.
     */
    private function getBasePrice(ProductVariant $variant, Currency $currency): ?PriceDataType
    {
        $basePriceModel = $variant->prices->first(function ($price) use ($currency) {
            return $price->currency_id === $currency->id
                && $price->customer_group_id === null
                && $price->min_quantity === 1;
        });

        if ($basePriceModel) {
            return $basePriceModel->price ?? null;
        }

        $defaultGroup = CustomerGroup::getDefault();

        if (! $defaultGroup) {
            return null;
        }

        $fallbackPriceModel = $variant->prices->first(function ($price) use ($defaultGroup, $currency) {
            return $price->currency_id === $currency->id
                && $price->customer_group_id === $defaultGroup->id
                && $price->min_quantity === 1;
        });

        return $fallbackPriceModel->price ?? null;
    }

    /**
     * Return a standardized empty pricing array structure.
     *
     * @return array<string, mixed>
     */
    private function emptyPricingData(): array
    {
        return [
            'current' => null,
            'currentWithTax' => null,
            'strikeThrough' => null,
            'hasDiscount' => false,
            'isFallback' => false,
        ];
    }
}