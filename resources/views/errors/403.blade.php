<x-site title="Нет доступа">
    <div class="wrap reading">
        <span class="text-link">403</span>
        @if(request()->routeIs('verification.verify') && auth()->check())
            <h1>{{ __('Проверьте аккаунт') }}</h1>
            <p>{{ __('Письмо отправлено на другой адрес. Выйдите из текущего аккаунта, откройте ссылку из письма ещё раз и войдите с нужным адресом.') }}</p>
            <form method="post" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <x-ui.button type="submit">{{ __('Выйти') }}</x-ui.button>
            </form>
        @else
            <h1>{{ __('Нет доступа к странице') }}</h1>
            <a class="btn btn-primary" href="{{ route('home') }}">{{ __('На главную') }} <x-ui.icon name="arrow-right"/></a>
        @endif
    </div>
</x-site>
