<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Lunar\Exceptions\MissingCurrencyPriceException;
use Lunar\Facades\CartSession;
use Lunar\Models\Cart;
use Lunar\Models\Currency;

/**
 * Middleware to set the active storefront currency from the session and
 * ensure the current cart uses the same currency.
 *
 * This acts as a guard for edge-cases such as session restore, bookmark
 * access, or currency changes that happened outside the CurrencySwitcher
 * component (e.g. via a direct URL).
 */
class StorefrontCurrency
{
    /**
     * Handle an incoming request.
     *
     * Sets the active currency in the container and synchronizes the cart's
     * currency_id when it differs from the session value.
     *
     * @param  Request  $request  The incoming HTTP request.
     * @param  Closure  $next     The next middleware in the pipeline.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $currencyCode = Session::get('currency_code');

        if (! $currencyCode) {
            return $next($request);
        }

        $currency = Currency::where('code', $currencyCode)->first();

        if (! $currency) {
            return $next($request);
        }

        app()->instance('activeStorefrontCurrency', $currency);

        $this->ensureCartCurrencyMatches($currency);

        return $next($request);
    }

    /**
     * If a cart exists and its currency differs from the session currency,
     * update the cart so prices, taxes and any Stripe payment intent stay
     * consistent.
     *
     * @param  Currency  $currency  The currency resolved from the session.
     */
    private function ensureCartCurrencyMatches(Currency $currency): void
    {
        try {
            $cart = CartSession::current();
        } catch (MissingCurrencyPriceException) {
            $this->recoverCartCurrency($currency);

            return;
        }

        if (! $cart) {
            return;
        }

        if ((int) $cart->currency_id === (int) $currency->id) {
            return;
        }

        $previousCurrencyId = $cart->currency_id;

        $cart->update(['currency_id' => $currency->id]);

        try {
            $cart->calculate();
        } catch (MissingCurrencyPriceException) {
            $cart->update(['currency_id' => $previousCurrencyId]);

            $fallback = Currency::find($previousCurrencyId);

            if ($fallback) {
                Session::put('currency_code', $fallback->code);
                app()->instance('activeStorefrontCurrency', $fallback);
            }
        }
    }

    /**
     * Recover from a cart stuck with a currency that has no prices.
     *
     * Loads the cart directly via Eloquent (bypassing calculate),
     * reverts its currency to the default, and updates the session.
     *
     * @param Currency $currency The currency that was attempted.
     */
    private function recoverCartCurrency(Currency $currency): void
    {
        $sessionKey = config('lunar.cart_session.session_key', 'lunar_cart');
        $cartId = Session::get($sessionKey);

        if (! $cartId) {
            return;
        }

        $cart = Cart::find($cartId);

        if (! $cart) {
            return;
        }

        $default = Currency::getDefault();

        if (! $default) {
            return;
        }

        $cart->update(['currency_id' => $default->id]);

        // Tell CartSessionManager to use the fixed cart, clearing any
        // stale cached instance that would re-trigger the exception.
        CartSession::use($cart->refresh());

        Session::put('currency_code', $default->code);
        app()->instance('activeStorefrontCurrency', $default);
    }
}
