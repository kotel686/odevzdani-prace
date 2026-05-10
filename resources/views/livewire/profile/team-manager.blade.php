<div class="overflow-hidden">
    <div class="p-6 text-gray-900">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-6">
            {{ __('profile.team.title', ['name' => $customer->first_name . ' ' . $customer->last_name]) }}
        </h2>

        {{ $this->table }}

    </div>
</div>