<div x-data="{
  stripe: null,
  policy: @entangle('policy'),
  paymentElement: null,
  error: null,
  get processing() { return Alpine.store('stripeCheckout').processing; },
  set processing(val) { Alpine.store('stripeCheckout').processing = val; },
  handleSubmit() {
    this.processing = true
    this.error = null

    address = {
      city: '{{ addslashes($this->billing->city) }}',
      country: '{{ addslashes($this->billing->country->iso2) }}',
      line1: '{{ addslashes($this->billing->line_one) }}',
      line2: '{{ addslashes($this->billing->line_two) }}',
      postal_code: '{{ addslashes($this->billing->postcode) }}',
      state: '{{ addslashes($this->billing->state) }}',
    }

    this.stripe.confirmPayment({
        elements,
        confirmParams: {
          // Make sure to change this to your payment completion page
          return_url: '{{ $returnUrl ?: url()->current() }}',
          payment_method_data: {
            billing_details: {
              name: '{{ $this->billing->first_name }} {{ $this->billing->last_name }}',
              email: '{{ $this->billing->contact_email }}',
              phone: '{{ $this->billing->contact_phone }}',
              address
            }
          }
        },
      }).then(result => {
        if (result.error) {
          this.error = result.error.message
          this.processing = false
        }
      }).catch(error => {
        this.processing = false
      })
  },
  init() {
    this.stripe = Stripe('{{ config('services.stripe.public_key')}}', {
      locale: '{{ str_replace('_', '-', app()->getLocale()) }}'
    });

    elements = this.stripe.elements({
      clientSecret: '{{ $this->clientSecret }}'
    });

    this.paymentElement = elements.create('payment', {
      fields: {
        billingDetails: 'never'
      }
    });
    this.paymentElement.mount(this.$refs.paymentElement);
  }
}">
  <form id="stripe-payment-form" x-ref="payment-form" x-on:submit.prevent="handleSubmit()">
    <div x-ref="paymentElement">
    </div>
    <div x-show="error" x-text="error" class="p-3 mt-4 text-sm text-red-600 rounded bg-red-50"></div>
  </form>
</div>