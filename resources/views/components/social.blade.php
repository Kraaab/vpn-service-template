<div class="social" x-show="mode === 'login' || mode === 'register'"
     x-data="{ notice: @js(session('social_error')) }" x-init="$watch('mode', () => notice = null)">
    @foreach(['google' => 'Google', 'apple' => 'Apple'] as $provider => $name)
        <a class="btn btn-secondary" href="{{ route('social.start', $provider) }}"
           @unless(\App\Services\OpenIdClient::configured($provider))
               @click.prevent="notice = @js(__('Вход через :name пока не настроен. Используйте почту.', ['name' => $name]))"
           @endunless>
            @if($provider === 'google')
                <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5 5 0 0 1-2.21 3.32v2.76h3.57c2.09-1.92 3.28-4.74 3.28-8.09Z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.76c-.98.66-2.23 1.05-3.71 1.05-2.86 0-5.29-1.93-6.16-4.53H2.15v2.84A11 11 0 0 0 12 23Z"/>
                    <path fill="#FBBC05" d="M5.84 14.1A6.6 6.6 0 0 1 5.5 12c0-.73.12-1.44.34-2.1V7.06H2.15A11 11 0 0 0 1 12c0 1.77.42 3.45 1.15 4.94Z"/>
                    <path fill="#EA4335" d="M12 5.37c1.62 0 3.06.56 4.2 1.64l3.15-3.15A10.58 10.58 0 0 0 12 1a11 11 0 0 0-9.85 6.06L5.84 9.9C6.71 7.3 9.14 5.37 12 5.37Z"/>
                </svg>
            @else
                <x-platform-icon platform="macos"/>
            @endif
            {{ __('Продолжить с :name', ['name' => $name]) }}
        </a>
    @endforeach
    <small x-show="notice" x-text="notice" role="status"></small>
    <div>{{ __('или по почте') }}</div>
</div>
