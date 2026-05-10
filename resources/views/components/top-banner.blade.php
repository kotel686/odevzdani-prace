<div x-data="countdown('{{ $banner->ends_at->toIso8601String() }}')" style="background-color: {{ $banner->background_color }}; color: {{ $banner->text_color }};"
    class="w-full px-4 py-2 text-center text-sm font-medium">
    <span>{{ $banner->title }}</span>

    <span class="mx-2 font-bold" x-show="timeLeft.total > 0" x-cloak>
        {{ __('campaign_banner.frontend.ends_in') }}
        <span x-text="timeLeft.days > 0 ? timeLeft.days + 'd ' : ''"></span>
        <span x-text="String(timeLeft.hours).padStart(2, '0') + ':'"></span>
        <span x-text="String(timeLeft.minutes).padStart(2, '0') + ':'"></span>
        <span x-text="String(timeLeft.seconds).padStart(2, '0')"></span>
    </span>

    @if ($banner->promo_code)
        <span class="ml-2 font-bold bg-white/20 px-2 py-1 rounded">
            {{ __('campaign_banner.frontend.code') }} {{ $banner->promo_code }}
        </span>
    @endif
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('countdown', (endTime) => ({
            target: new Date(endTime).getTime(),
            timeLeft: {
                total: 0,
                days: 0,
                hours: 0,
                minutes: 0,
                seconds: 0
            },

            init() {
                this.updateTimer();
                setInterval(() => this.updateTimer(), 1000);
            },

            updateTimer() {
                const now = new Date().getTime();
                const distance = this.target - now;

                if (distance < 0) {
                    this.timeLeft = {
                        total: 0,
                        days: 0,
                        hours: 0,
                        minutes: 0,
                        seconds: 0
                    };
                    return;
                }

                this.timeLeft = {
                    total: distance,
                    days: Math.floor(distance / (1000 * 60 * 60 * 24)),
                    hours: Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
                    minutes: Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)),
                    seconds: Math.floor((distance % (1000 * 60)) / 1000)
                };
            }
        }))
    })
</script>
