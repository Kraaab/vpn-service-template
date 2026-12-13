@php
    $devices = config('demo.devices');
    $subscription = config('demo.subscription');
    $overview = request()->routeIs('account');
@endphp
<x-site :title="$overview ? 'Личный кабинет' : 'Мои устройства'">
    <div class="wrap cabinet">
        <h1>{{ __('Личный кабинет') }}</h1>
        <div class="identity"><x-ui.icon name="mail" :size="18"/>{{ auth()->user()->email }}</div>
        <nav class="sections" aria-label="{{ __('Разделы кабинета') }}">
            <a href="{{ route('account') }}" @if($overview)aria-current="page"@endif><x-ui.icon name="layout-grid" :size="18"/>{{ __('Обзор') }}</a>
            <a href="{{ route('devices') }}" @unless($overview)aria-current="page"@endunless><x-ui.icon name="monitor-smartphone" :size="18"/>{{ __('Устройства') }}</a>
        </nav>

        @if($overview)
            <div class="overview">
                <section class="plan">
                    <div class="plan-title">
                        <h2>{{ __('Подписка') }}</h2>
                        <x-ui.badge>{{ __('Активна') }}</x-ui.badge>
                    </div>
                    <strong>{{ $subscription['plan'] }}</strong>
                    <p>{{ __('Действует до') }} {{ __($subscription['until']) }}</p>
                </section>
                <a class="device-summary" href="{{ route('devices') }}">
                    <h2>{{ __('Мои устройства') }} <x-ui.icon name="arrow-up-right"/></h2>
                    <strong>{{ count($devices) }} <span>{{ __('из') }} {{ $subscription['limit'] }}</span></strong>
                    <div class="slots" aria-hidden="true">
                        @for($i = 0; $i < $subscription['limit']; $i++)
                            <span @class(['used' => $i < count($devices)])></span>
                        @endfor
                    </div>
                </a>
            </div>
        @else
            <section class="device-list">
                <h2>{{ __('Мои устройства') }}</h2>
                @forelse($devices as $device)
                    <div class="device-row">
                        <span class="tile-icon"><x-ui.icon :name="$device['icon']" :size="23"/></span>
                        <div>
                            <h3>{{ $device['name'] }}</h3>
                            <p>{{ $device['system'] }}</p>
                        </div>
                        <div>
                            <small>{{ __('Последняя активность') }}</small>
                            <p>{{ __($device['active']) }}</p>
                        </div>
                    </div>
                @empty
                    <p>{{ __('Устройств пока нет.') }}</p>
                @endforelse
            </section>
        @endif
        <p class="demo-hint"><x-ui.icon name="info" :size="18"/>{{ __('Демоверсия. Подписка и устройства показаны для примера.') }}</p>
    </div>
</x-site>
