@props(['title' => null, 'landing' => false])
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="no-referrer">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('brand.name') }}</title>
    @if($landing)
        <meta name="description" content="{{ config('product.intro') }}">
        <link rel="preload" href="{{ asset('aurora.webp') }}" as="image">
    @else
        <meta name="robots" content="noindex">
    @endif
    <link rel="icon" href="{{ asset(config('brand.logo')) }}">
    <style>:root { --landscape: url("{{ asset('aurora.webp') }}") }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="website {{ $landing ? 'landing' : '' }}" x-data="{menu:false}" @keydown.escape.window="menu = false">
    <a class="skip-site" href="#content">К содержимому</a>
    <header class="mast" @click.outside="menu = false">
        <div class="wrap mast-inner">
            <x-brand/>
            <nav id="primary" :class="{expanded:menu}" aria-label="Основное меню">
                @foreach(config('product.menu') as $id => $label)
                    <a href="{{ route('home') }}#{{ $id }}" @click="menu = false">{{ $label }}</a>
                @endforeach
            </nav>
            <div class="mast-actions">
                @auth
                    @if(request()->routeIs('account', 'devices'))
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <x-ui.button variant="secondary" type="submit" class="enter" icon="log-out">Выйти</x-ui.button>
                        </form>
                    @else
                        <a class="btn enter" href="{{ route('account') }}"><x-ui.icon name="user" :size="18"/>Личный кабинет</a>
                    @endif
                @else
                    <a class="btn enter" @if($landing) @click.prevent="$dispatch('open-auth','login')" @endif href="{{ route('home', ['auth'=>'login']) }}"><x-ui.icon name="user" :size="18"/>Войти</a>
                @endauth
                <button class="menu-toggle icon-btn" aria-controls="primary" :aria-expanded="menu" aria-label="Меню" @click="menu = !menu">
                    <span x-show="!menu"><x-ui.icon name="menu" :size="24"/></span>
                    <span x-cloak x-show="menu"><x-ui.icon name="x" :size="24"/></span>
                </button>
            </div>
        </div>
    </header>
    <main id="content">{{ $slot }}</main>
    <x-footer/>
    @if($landing)
        @include('auth')
    @endif
</body>
</html>
