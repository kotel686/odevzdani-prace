<?php

namespace Tests\Unit\Traits;

use App\Traits\ManagesCheckoutSteps;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\Group;

/**
 * Pure unit tests for {@see ManagesCheckoutSteps}.
 *
 * The trait is a stateless step-machine that reads only public properties of
 * its host (`$cart`, `$shippingIsBilling`, `$shippingOptions`) and writes only
 * to its own (`$currentStep`, `$chosenShipping`). It has no facade calls, no
 * persistence, no I/O. Tests therefore extend the bare PHPUnit TestCase and
 * stub the host with an anonymous class plus stdClass cart doubles — the
 * Laravel application is never booted, no migrations run, no DB is opened.
 */
#[Group('traits.manages-checkout-steps')]
class ManagesCheckoutStepsTest extends TestCase
{
    /**
     * Build an anonymous host class that uses the trait, with the surrounding
     * checkout state injected via constructor property promotion.
     *
     * @param  object|null  $cart  Stub cart exposing `shippingAddress` / `billingAddress`.
     * @param  bool  $shippingIsBilling  Whether the billing block is mirrored from shipping.
     * @param  Collection<int, object>|null  $shippingOptions  Stub of available shipping options.
     */
    protected function makeHost(
        ?object $cart,
        bool $shippingIsBilling = true,
        ?Collection $shippingOptions = null,
    ): object {
        return new class($cart, $shippingIsBilling, $shippingOptions ?? new Collection)
        {
            use ManagesCheckoutSteps;

            public function __construct(
                public ?object $cart,
                public bool $shippingIsBilling,
                public Collection $shippingOptions,
            ) {}
        };
    }

    /**
     * Build a stub shipping option exposing the {@see getIdentifier()} method
     * the trait calls when pre-selecting a default option.
     *
     * @param  string  $identifier  The identifier the option should report.
     */
    protected function shippingOption(string $identifier): object
    {
        return new class($identifier)
        {
            public function __construct(private string $identifier) {}

            public function getIdentifier(): string
            {
                return $this->identifier;
            }
        };
    }

    /**
     * Without a shipping address the user must be sent back to step 1.
     */
    public function test_step_is_1_without_shipping_address(): void
    {
        $host = $this->makeHost(cart: (object) ['shippingAddress' => null]);

        $host->determineCheckoutStep();

        $this->assertSame(1, $host->currentStep);
    }

    /**
     * A shipping address with no contact e-mail is considered incomplete.
     */
    public function test_step_is_1_when_shipping_address_has_no_email(): void
    {
        $host = $this->makeHost(cart: (object) [
            'shippingAddress' => (object) [
                'contact_email' => null,
                'shipping_option' => null,
            ],
        ]);

        $host->determineCheckoutStep();

        $this->assertSame(1, $host->currentStep);
    }

    /**
     * With a complete shipping address but no chosen option the user advances
     * to step 2 and the first available option is pre-selected.
     */
    public function test_step_is_2_with_shipping_address_no_option(): void
    {
        $host = $this->makeHost(
            cart: (object) [
                'shippingAddress' => (object) [
                    'contact_email' => 'test@example.com',
                    'shipping_option' => null,
                ],
            ],
            shippingOptions: new Collection([
                $this->shippingOption('BASDEL'),
                $this->shippingOption('EXPRESS'),
            ]),
        );

        $host->determineCheckoutStep();

        $this->assertSame(2, $host->currentStep);
        $this->assertSame('BASDEL', $host->chosenShipping);
    }

    /**
     * When billing is detached from shipping and no billing address exists,
     * the user lands on the billing step.
     */
    public function test_step_is_3_with_shipping_option_separate_billing_missing(): void
    {
        $host = $this->makeHost(
            cart: (object) [
                'shippingAddress' => (object) [
                    'contact_email' => 'test@example.com',
                    'shipping_option' => 'BASDEL',
                ],
                'billingAddress' => null,
            ],
            shippingIsBilling: false,
        );

        $host->determineCheckoutStep();

        $this->assertSame(3, $host->currentStep);
        $this->assertSame('BASDEL', $host->chosenShipping);
    }

    /**
     * When shipping doubles as billing, no separate billing address is needed
     * and the user proceeds directly to payment.
     */
    public function test_step_is_4_when_shipping_doubles_as_billing(): void
    {
        $host = $this->makeHost(
            cart: (object) [
                'shippingAddress' => (object) [
                    'contact_email' => 'test@example.com',
                    'shipping_option' => 'BASDEL',
                ],
            ],
            shippingIsBilling: true,
        );

        $host->determineCheckoutStep();

        $this->assertSame(4, $host->currentStep);
        $this->assertSame('BASDEL', $host->chosenShipping);
    }

    /**
     * Both addresses present and complete, with billing detached: payment step.
     */
    public function test_step_is_4_when_everything_is_set(): void
    {
        $host = $this->makeHost(
            cart: (object) [
                'shippingAddress' => (object) [
                    'contact_email' => 'test@example.com',
                    'shipping_option' => 'BASDEL',
                ],
                'billingAddress' => (object) ['first_name' => 'John'],
            ],
            shippingIsBilling: false,
        );

        $host->determineCheckoutStep();

        $this->assertSame(4, $host->currentStep);
    }

    /**
     * The step labels are stable so tests that pin them act as a regression
     * trip-wire if anyone reorders the checkout flow.
     */
    public function test_step_mapping_constants(): void
    {
        $host = $this->makeHost(cart: (object) ['shippingAddress' => null]);

        $this->assertSame([
            'shipping_address' => 1,
            'shipping_option' => 2,
            'billing_address' => 3,
            'payment' => 4,
        ], $host->steps);
    }
}
