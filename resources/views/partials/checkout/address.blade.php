<form wire:submit="saveAddress('{{ $type }}')"
      class="bg-white border border-gray-100 rounded-xl">
    <div class="flex items-center justify-between h-16 px-6 border-b border-gray-100">
        <h3 class="text-lg font-medium">
            {{ __('checkout.address_form.' . $type . '_details') }}
        </h3>

        @if ($type == 'shipping' && $step == $currentStep)
            <label class="flex items-center p-2 rounded-lg cursor-pointer hover:bg-gray-50">
                <input class="w-5 h-5 text-green-600 border-gray-100 rounded focus:ring-primary-500"
                       type="checkbox"
                       value="1"
                       wire:model.live="shippingIsBilling" />

                <span class="ml-2 text-xs font-medium">
                    {{ __('checkout.address_form.same_as_billing') }}
                </span>
            </label>
        @endif

        @if ($currentStep > $step)
            <button class="px-5 py-2 text-sm font-medium text-gray-600 transition rounded-lg hover:bg-gray-100 hover:text-gray-700"
                    type="button"
                    wire:click.prevent="$set('currentStep', {{ $step }})">
                {{ __('checkout.navigation.edit') }}
            </button>
        @endif
    </div>

    @if ($currentStep >= $step)
        <div class="p-6">
            @if ($step == $currentStep)
                <div class="grid grid-cols-6 gap-4">
                    <x-input.group class="col-span-3"
                                   label="{{ __('checkout.address_form.labels.first_name') }}"
                                   :errors="$errors->get($type . 'Form.first_name')"
                                   required>
                        <x-input.text wire:model.live="{{ $type }}Form.first_name"
                                      required />
                    </x-input.group>

                    <x-input.group class="col-span-3"
                                   label="{{ __('checkout.address_form.labels.last_name') }}"
                                   :errors="$errors->get($type . 'Form.last_name')"
                                   required>
                        <x-input.text wire:model.live="{{ $type }}Form.last_name"
                                      required />
                    </x-input.group>

                    <x-input.group class="col-span-6 sm:col-span-3"
                                   label="{{ __('checkout.address_form.labels.contact_phone') }}"
                                   :errors="$errors->get($type . 'Form.contact_phone')">
                        <x-input.text wire:model.live="{{ $type }}Form.contact_phone"
                                      type="tel"
                                      inputmode="tel" />
                    </x-input.group>

                    <x-input.group class="col-span-6 sm:col-span-3"
                                   label="{{ __('checkout.address_form.labels.contact_email') }}"
                                   :errors="$errors->get($type . 'Form.contact_email')"
                                   required>
                        <x-input.text wire:model.live="{{ $type }}Form.contact_email"
                                      type="email"
                                      required />
                    </x-input.group>

                    <div class="col-span-6">
                        <label class="inline-flex items-center p-2 rounded-lg cursor-pointer hover:bg-gray-50">
                            <input class="w-5 h-5 text-green-600 border-gray-100 rounded focus:ring-primary-500"
                                   type="checkbox"
                                   value="1"
                                   wire:model.live="{{ $type }}Form.is_business" />

                            <span class="ml-2 text-sm font-medium">
                                {{ __('checkout.address_form.labels.is_business') }}
                            </span>
                        </label>
                    </div>

                    @if ($this->{$type . 'Form'}->is_business)
                        <x-input.group class="col-span-6"
                                       label="{{ __('checkout.address_form.labels.company_name') }}"
                                       :errors="$errors->get($type . 'Form.company_name')"
                                       required>
                            <x-input.text wire:model.live="{{ $type }}Form.company_name"
                                          required />
                        </x-input.group>

                        <x-input.group class="col-span-6 sm:col-span-3"
                                       label="{{ __('checkout.address_form.labels.company_registration_number') }}"
                                       :errors="$errors->get($type . 'Form.company_registration_number')"
                                       required>
                            <x-input.text wire:model.live="{{ $type }}Form.company_registration_number"
                                          required />
                        </x-input.group>

                        <div class="col-span-6 sm:col-span-3 flex items-end">
                            <label class="inline-flex items-center p-2 rounded-lg cursor-pointer hover:bg-gray-50">
                                <input class="w-5 h-5 text-green-600 border-gray-100 rounded focus:ring-primary-500"
                                       type="checkbox"
                                       value="1"
                                       wire:model.live="{{ $type }}Form.is_vat_payer" />

                                <span class="ml-2 text-sm font-medium">
                                    {{ __('checkout.address_form.labels.is_vat_payer') }}
                                </span>
                            </label>
                        </div>

                        @if ($this->{$type . 'Form'}->is_vat_payer)
                            <x-input.group class="col-span-6 sm:col-span-3"
                                           label="{{ __('checkout.address_form.labels.vat_number') }}"
                                           :errors="$errors->get($type . 'Form.vat_number')"
                                           required>
                                <x-input.text wire:model.live="{{ $type }}Form.vat_number"
                                              required />
                            </x-input.group>
                        @endif
                    @endif

                    <div class="col-span-6">
                        <hr class="h-px my-4 bg-gray-100 border-none">
                    </div>

                    <x-input.group class="col-span-3 sm:col-span-2"
                                   label="{{ __('checkout.address_form.labels.line_one') }}"
                                   :errors="$errors->get($type . 'Form.line_one')"
                                   required>
                        <x-input.text wire:model.live="{{ $type }}Form.line_one"
                                      required />
                    </x-input.group>

                    <x-input.group class="col-span-3 sm:col-span-2"
                                   label="{{ __('checkout.address_form.labels.line_two') }}"
                                   :errors="$errors->get($type . 'Form.line_two')">
                        <x-input.text wire:model.live="{{ $type }}Form.line_two" />
                    </x-input.group>

                    <x-input.group class="col-span-3 sm:col-span-2"
                                   label="{{ __('checkout.address_form.labels.line_three') }}"
                                   :errors="$errors->get($type . 'Form.line_three')">
                        <x-input.text wire:model.live="{{ $type }}Form.line_three" />
                    </x-input.group>

                    <x-input.group class="col-span-3 sm:col-span-2"
                                   label="{{ __('checkout.address_form.labels.city') }}"
                                   :errors="$errors->get($type . 'Form.city')"
                                   required>
                        <x-input.text wire:model.live="{{ $type }}Form.city"
                                      required />
                    </x-input.group>

                    <x-input.group class="col-span-3 sm:col-span-2"
                                   label="{{ __('checkout.address_form.labels.state') }}"
                                   :errors="$errors->get($type . 'Form.state')">
                        <x-input.text wire:model.live="{{ $type }}Form.state" />
                    </x-input.group>

                    <x-input.group class="col-span-3 sm:col-span-2"
                                   label="{{ __('checkout.address_form.labels.postcode') }}"
                                   :errors="$errors->get($type . 'Form.postcode')"
                                   required>
                        <x-input.text wire:model.live="{{ $type }}Form.postcode"
                                      inputmode="text"
                                      autocomplete="postal-code"
                                      required />
                    </x-input.group>

                    <x-input.group class="col-span-6"
                                   label="{{ __('checkout.address_form.labels.country') }}"
                                   required>
                        <select class="w-full p-3 border border-gray-200 rounded-lg sm:text-sm focus:ring-primary-500 focus:border-primary-500"
                                wire:model.live="{{ $type }}Form.country_id">
                            <option value>{{ __('checkout.address_form.placeholders.select_country') }}</option>
                            @foreach ($this->countries as $country)
                                <option value="{{ $country->id }}"
                                        wire:key="country_{{ $country->id }}">
                                    {{ $country->native }}
                                </option>
                            @endforeach
                        </select>
                    </x-input.group>
                </div>
            @elseif($currentStep > $step)
                <dl class="grid grid-cols-1 gap-8 text-sm sm:grid-cols-2">
                    <div>
                        <div class="space-y-4">
                            <div>
                                <dt class="font-medium text-gray-900">
                                    {{ __('checkout.address_display.name') }}
                                </dt>
                                <dd class="mt-0.5 text-gray-600">
                                    {{ $this->{$type . 'Form'}->first_name }} {{ $this->{$type . 'Form'}->last_name }}
                                </dd>
                            </div>

                            @if ($this->{$type . 'Form'}->company_name)
                                <div>
                                    <dt class="font-medium text-gray-900">
                                        {{ __('checkout.address_display.company') }}
                                    </dt>

                                    <dd class="mt-0.5 text-gray-600">
                                        {{ $this->{$type . 'Form'}->company_name }}
                                    </dd>
                                </div>
                            @endif

                            @if ($this->{$type . 'Form'}->company_registration_number)
                                <div>
                                    <dt class="font-medium text-gray-900">
                                        {{ __('checkout.address_display.company_registration_number') }}
                                    </dt>

                                    <dd class="mt-0.5 text-gray-600">
                                        {{ $this->{$type . 'Form'}->company_registration_number }}
                                    </dd>
                                </div>
                            @endif

                            @if ($this->{$type . 'Form'}->vat_number)
                                <div>
                                    <dt class="font-medium text-gray-900">
                                        {{ __('checkout.address_display.vat_number') }}
                                    </dt>

                                    <dd class="mt-0.5 text-gray-600">
                                        {{ $this->{$type . 'Form'}->vat_number }}
                                    </dd>
                                </div>
                            @endif

                            @if ($this->{$type . 'Form'}->contact_phone)
                                <div>
                                    <dt class="font-medium text-gray-900">
                                        {{ __('checkout.address_display.phone_number') }}
                                    </dt>

                                    <dd class="mt-0.5 text-gray-600">
                                        {{ $this->{$type . 'Form'}->contact_phone }}
                                    </dd>
                                </div>
                            @endif

                            <div>
                                <dt class="font-medium text-gray-900">
                                    {{ __('checkout.address_display.email') }}
                                </dt>

                                <dd class="mt-0.5 text-gray-600">
                                    {{ $this->{$type . 'Form'}->contact_email }}
                                </dd>
                            </div>
                        </div>
                    </div>

                    <div>
                        <dt class="font-medium text-gray-900">
                            {{ __('checkout.address_display.address') }}
                        </dt>

                        <dd class="mt-0.5 text-gray-600">
                            {{ $this->{$type . 'Form'}->line_one }}<br>
                            @if ($this->{$type . 'Form'}->line_two)
                                {{ $this->{$type . 'Form'}->line_two }}<br>
                            @endif
                            @if ($this->{$type . 'Form'}->line_three)
                                {{ $this->{$type . 'Form'}->line_three }}<br>
                            @endif
                            @if ($this->{$type . 'Form'}->city)
                                {{ $this->{$type . 'Form'}->city }}<br>
                            @endif
                            @if ($this->{$type . 'Form'}->state)
                                {{ $this->{$type . 'Form'}->state }}<br>
                            @endif
                            {{ $this->{$type . 'Form'}->postcode }}<br>

                            @if($this->{$type . 'Form'}->country_id)
                                {{ $this->countries->firstWhere('id', $this->{$type . 'Form'}->country_id)?->native }}
                            @endif
                        </dd>
                    </div>
                </dl>
            @endif

            @if ($step == $currentStep)
                <div class="mt-6 text-right">
                    <button class="px-5 py-3 text-sm font-medium text-white transition rounded-lg bg-primary-600 hover:bg-primary-500 focus:ring-4 focus:ring-primary-200"
                            type="submit"
                            wire:key="submit_btn"
                            wire:loading.attr="disabled"
                            wire:target="saveAddress">
                        <span wire:loading.remove
                              wire:target="saveAddress">
                            {{ __('checkout.address_form.actions.save_address') }}
                        </span>

                        <span wire:loading
                              wire:target="saveAddress">
                            <span class="inline-flex items-center">
                                {{ __('checkout.address_form.actions.saving') }}

                                <x-icon.loading class="w-4 h-4 ml-2 animate-spin" />
                            </span>
                        </span>
                    </button>
                </div>
            @endif
        </div>
    @endif
</form>
