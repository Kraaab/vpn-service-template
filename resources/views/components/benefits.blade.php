@php
    $example = config('product.benefits');
@endphp
<section class="route-demo" id="benefits" aria-labelledby="route-title">
    <div class="route-heading">
        <h2 id="route-title">{{ __($example['title']) }}</h2>
        <fieldset class="route-switch">
            <legend class="sr-only">{{ __('Сравнить маршруты') }}</legend>
            <label>
                <input class="sr-only" type="radio" name="route-mode" value="direct">
                <span>{{ __('Без VPN') }}</span>
            </label>
            <label>
                <input class="sr-only" type="radio" name="route-mode" value="vpn" checked>
                <span>{{ __('С VPN') }}</span>
            </label>
        </fieldset>
    </div>
    <div class="route-diagram">
        <x-route-art/>
        <div class="route-labels">
            <div>
                {{ __('Устройство') }}
                <span>{{ $example['device'] }}</span>
            </div>
            <div class="via-server">
                {{ config('brand.name') }}
                <span>{{ $example['server'] }}</span>
            </div>
            <div class="via-direct">
                {{ __('Напрямую') }}
                <span>—</span>
            </div>
            <div aria-live="polite" aria-atomic="true">
                {{ __('Сайт видит') }}
                <span class="via-server">{{ $example['server'] }}</span>
                <span class="via-direct">{{ $example['device'] }}</span>
            </div>
        </div>
    </div>
    <div class="route-caption" aria-live="polite">
        <p class="via-server">{{ __($example['vpn']) }}</p>
        <p class="via-direct">{{ __($example['direct']) }}</p>
        <small>{{ __('Демонстрация с условными IP-адресами') }}</small>
    </div>
</section>
