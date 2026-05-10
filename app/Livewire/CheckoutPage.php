<?php

namespace App\Livewire;

use App\Actions\Checkout\ProcessCheckoutAction;
use App\Exceptions\PaymentAuthorizationException;
use App\Livewire\Forms\Checkout\AddressForm;
use App\Models\SiteSetting;
use App\Traits\HandlesPaymentRedirects;
use App\Traits\ManagesCheckoutSteps;
use App\Traits\PrefillsCustomerAddresses;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Lunar\Exceptions\MissingCurrencyPriceException;
use Lunar\Facades\CartSession;
use Lunar\Facades\ShippingManifest;
use Lunar\Models\Cart;
use Lunar\Models\Country;
use Lunar\Models\Currency;
use Lunar\Models\Customer;
use Z3d0X\FilamentFabricator\Facades\FilamentFabricator;

/**
 * Main component for the checkout process.
 */
class CheckoutPage extends Component
{
    use HandlesPaymentRedirects;
    use ManagesCheckoutSteps;
    use PrefillsCustomerAddresses;

    /**
     * @var Cart|null The current Cart instance.
     */
    public ?Cart $cart;

    /**
     * @var AddressForm The shipping address form object.
     */
    public AddressForm $shippingForm;

    /**
     * @var AddressForm The billing address form object.
     */
    public AddressForm $billingForm;

    /**
     * @var bool Whether the shipping address is the billing address too.
     */
    public bool $shippingIsBilling = true;

    /**
     * @var bool Whether the user has accepted the Terms & Conditions.
     */
    public bool $termsAccepted = false;

    /** @var bool Whether the user has accepted the GDPR / Privacy policy */
    public bool $gdprAccepted = false;

    /**
     * @var array<string, string> Component event listeners.
     */
    protected $listeners = [
        'cartUpdated' => 'refreshCart',
        'selectedShippingOption' => 'refreshCart',
    ];

    /**
     * Component validation rules.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'shippingIsBilling' => 'boolean',
            'chosenShipping' => 'required',
            'termsAccepted' => 'accepted',
            'gdprAccepted' => 'accepted',
        ];
    }

    /**
     * Mount the component, initialize the cart, and populate forms.
     *
     * @return RedirectResponse|void
     */
    public function mount()
    {
        try {
            $this->cart = CartSession::current();
        } catch (MissingCurrencyPriceException) {
            return $this->redirect('/');
        }

        if (! $this->cart) {
            return $this->redirect('/');
        }

        // Delegate to the trait to handle payment redirects
        if ($redirect = $this->handlePaymentIntentRedirect($this->cart)) {
            return $redirect;
        }

        // Load existing addresses from the Cart Session
        $this->shippingForm->setAddress($this->cart->shippingAddress);
        $this->billingForm->setAddress($this->cart->billingAddress);

        // Fallback to prefilling from the active customer profile if cart addresses are empty
        $this->prefillCustomerAddresses($this->cart);

        $this->determineCheckoutStep();
    }

    /**
     * Rehydrate the cart instance on subsequent Livewire requests.
     *
     * Also ensures the cart currency matches the session currency so that
     * the Stripe payment component always creates a PaymentIntent in the
     * correct currency.
     */
    public function hydrate(): void
    {
        try {
            $this->cart = CartSession::current();
        } catch (MissingCurrencyPriceException) {
            $this->cart = null;

            return;
        }

        $this->ensureCartCurrencyIsInSync();
    }

    /**
     * Trigger an event to refresh addresses.
     */
    public function triggerAddressRefresh(): void
    {
        $this->dispatch('refreshAddress');
    }

    /**
     * Refresh the cart instance from the session.
     */
    public function refreshCart(): void
    {
        try {
            $this->cart = CartSession::current();
        } catch (MissingCurrencyPriceException) {
            $this->cart = null;
        }
    }

    /**
     * Retrieve the currently selected shipping option.
     *
     * @return mixed
     */
    public function getShippingOptionProperty()
    {
        $shippingAddress = $this->cart->shippingAddress;

        if (! $shippingAddress || ! $option = $shippingAddress->shipping_option) {
            return null;
        }

        return ShippingManifest::getOptions($this->cart)->first(function ($opt) use ($option) {
            return $opt->getIdentifier() == $option;
        });
    }

    /**
     * Validate and save the address for a given type (shipping or billing).
     *
     * @param  string  $type  The address type to save.
     */
    public function saveAddress(string $type): void
    {
        if ($type === 'shipping') {
            $this->shippingForm->validate();
            $this->cart->setShippingAddress($this->shippingForm->toModel());

            if ($this->shippingIsBilling) {
                $this->billingForm->fill($this->shippingForm->all());
                $this->cart->setBillingAddress($this->billingForm->toModel());
            }
        } elseif ($type === 'billing') {
            $this->billingForm->validate();
            $this->cart->setBillingAddress($this->billingForm->toModel());
        }

        $this->refreshCart();
        $this->determineCheckoutStep();
    }

    /**
     * Save the selected shipping option to the cart session.
     */
    public function saveShippingOption(): void
    {
        $option = $this->shippingOptions->first(fn ($option) => $option->getIdentifier() == $this->chosenShipping);

        CartSession::setShippingOption($option);

        $this->refreshCart();
        $this->determineCheckoutStep();
    }

    /**
     * Authorize payment and complete the checkout process.
     *
     * @return mixed
     */
    public function checkout(ProcessCheckoutAction $action)
    {
        $this->validate([
            'termsAccepted' => 'accepted',
            'gdprAccepted' => 'accepted',
        ]);

        try {
            $order = $action->execute($this->cart, $this->paymentType, [
                'payment_intent_client_secret' => $this->payment_intent_client_secret ?? null,
                'payment_intent' => $this->payment_intent ?? null,
            ]);
        } catch (PaymentAuthorizationException) {
            session()->flash('error', 'Payment failed. Please try again.');

            return;
        }

        return redirect()->route('checkout-success.view', ['orderId' => $order->id]);
    }

    /**
     * Navigate back from the payment step.
     * Skips the billing step if the user opted to use their shipping address for billing.
     */
    public function goBackFromPayment(): void
    {
        if ($this->shippingIsBilling) {
            $this->currentStep = $this->steps['shipping_option'];
        } else {
            $this->currentStep = $this->steps['billing_address'];
        }
    }

    /**
     * Retrieve the currently active customer profile from the session.
     */
    #[Computed]
    public function activeCustomer(): ?Customer
    {
        if (! Auth::check() || ! session()->has('active_customer_id')) {
            return null;
        }

        return Auth::user()->customers()->find(session('active_customer_id'));
    }

    /**
     * Retrieve a collection of available countries.
     */
    #[Computed]
    public function countries(): Collection
    {
        return Country::whereIn('iso3', ['GBR', 'USA'])->get();
    }

    /**
     * Retrieve the available shipping options for the cart.
     */
    #[Computed]
    public function shippingOptions(): Collection
    {
        return ShippingManifest::getOptions($this->cart);
    }

    /**
     * Updates the shipping is billing toggle state.
     *
     * * @param bool $value
     */
    public function updatedShippingIsBilling($value): void
    {
        if (! $value) {
            $this->billingForm->reset();

            if ($this->cart->billingAddress) {
                $this->cart->billingAddress->delete();
                $this->refreshCart();
            }
        } else {
            $this->billingForm->fill($this->shippingForm->all());

            if ($this->cart->shippingAddress) {
                $this->cart->setBillingAddress($this->billingForm->toModel());
                $this->refreshCart();
            }
        }

    }

    /**
     * Synchronize the cart currency with the session currency.
     *
     * If the user changed the currency (e.g. via the CurrencySwitcher or a
     * bookmark) while the checkout page is open, this recalculates the cart
     * so that totals, shipping, taxes, and the Stripe PaymentIntent all
     * reflect the correct currency.
     */
    private function ensureCartCurrencyIsInSync(): void
    {
        if (! $this->cart) {
            return;
        }

        $activeCurrency = app()->bound('activeStorefrontCurrency')
            ? app('activeStorefrontCurrency')
            : Currency::getDefault();

        if (! $activeCurrency) {
            return;
        }

        if ((int) $this->cart->currency_id === (int) $activeCurrency->id) {
            return;
        }

        $this->cart->update(['currency_id' => $activeCurrency->id]);
        $this->cart->calculate();
    }

    /**
     * Render the component view, passing the Terms & Conditions page URL.
     */
    public function render(): View
    {
        $settings = SiteSetting::first();
        $termsUrl = $settings?->terms_page_id
            ? FilamentFabricator::getPageUrlFromId($settings->terms_page_id)
            : null;
          $privacyUrl = $settings?->gdpr_page_id
            ? FilamentFabricator::getPageUrlFromId($settings->gdpr_page_id)
            : null;

        return view('livewire.checkout-page', [
            'termsUrl' => $termsUrl,
            'privacyUrl' => $privacyUrl,
        ])->layout('layouts.checkout');
    }
}
