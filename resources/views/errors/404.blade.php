<x-site title="Страница не найдена">
    <div class="wrap reading">
        <span class="text-link">404</span>
        <h1>{{ __('Страница не найдена') }}</h1>
        <a class="btn btn-primary" href="{{ route('home') }}">{{ __('На главную') }} <x-ui.icon name="arrow-right"/></a>
    </div>
</x-site>
