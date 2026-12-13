<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $sections[$section][0] }} · UI Kit · {{ config('brand.name') }}</title>
    <link rel="icon" href="{{ asset(config('brand.logo')) }}">
    <script>if (localStorage.getItem('kit-theme') === 'light') document.documentElement.dataset.light = '';</script>
    @vite(['resources/css/app.css', 'resources/css/kit.css', 'resources/js/app.js'])
</head>
<body x-data="catalog" @keydown.window="shortcut($event)" :class="{'collapsed': collapsed}">
    <a class="skip" href="#content">К содержимому</a>
    <aside class="rail">@include('kit.menu')</aside>
    <dialog x-ref="drawer" class="drawer" aria-label="Меню" @click.self="$el.close()">
        <div class="rail">
            <button class="dismiss icon-btn" aria-label="Закрыть" @click="$refs.drawer.close()"><x-ui.icon name="x"/></button>
            @include('kit.menu')
        </div>
    </dialog>
    <div class="workspace">
        <header class="topbar">
            <button class="icon-btn" aria-label="Переключить меню" @click="toggleMenu()">
                <span class="desktop"><x-ui.icon name="panel-left"/></span>
                <span class="mobile"><x-ui.icon name="menu"/></span>
            </button>
            <div class="line"></div>
            <a class="crumb" href="{{ route('kit') }}">UI Kit</a>
            <x-ui.icon name="chevron-right" class="crumb" :size="15" />
            <strong class="truncate">{{ $sections[$section][0] }}</strong>
            <button class="search ml-auto" aria-label="Поиск по каталогу" @click="search()">
                <x-ui.icon name="search" :size="18" />
                <span>Поиск компонентов</span>
                <kbd class="ml-auto" x-text="shortcutKey"></kbd>
            </button>
            <div class="line"></div>
            <button class="icon-btn" @click="theme()" :aria-label="light ? 'Тёмная тема' : 'Светлая тема'">
                <span x-show="!light"><x-ui.icon name="sun" :size="21"/></span>
                <span x-show="light" x-cloak><x-ui.icon name="moon" :size="21"/></span>
            </button>
        </header>
        <main id="content">
            @if($section === 'overview')
                <div class="hero">
                    <canvas role="presentation" aria-hidden="true"></canvas>
                    <div class="relative">
                        <div class="flex items-center gap-4">
                            <h1>{{ Str::beforeLast(config('brand.name'), ' VPN') }} <span>UI Kit</span></h1>
                            <span class="version">v0.1</span>
                        </div>
                        <p>Библиотека компонентов и стилей для {{ config('brand.name') }}</p>
                    </div>
                </div>
            @else
                <a class="back" href="{{ route('kit') }}"><x-ui.icon name="arrow-left" :size="17"/> К обзору</a>
                <h1>{{ $sections[$section][0] }}</h1>
            @endif
            @foreach($groups as $title => $items)
                @if(!$title) @continue @endif
                @if($section === 'overview')
                    <h2 class="group-title">{{ $title }}</h2>
                    <div class="grid gap-5 {{ $loop->index === 1 ? 'md:grid-cols-3' : 'md:grid-cols-2' }}">
                @endif
                @foreach($items as $slug => [$name, $icon])
                    @if($section === 'overview' || $section === $slug)
                        <section class="panel panel-{{ $slug }} {{ $section === 'overview' ? 'sample' : 'detail' }}">
                            @if($section === 'overview')
                                <h3><a href="{{ route('kit', $slug) }}">{{ $name }} <x-ui.icon name="arrow-up-right" :size="19"/></a></h3>
                            @endif
                            @include("kit.previews.$slug", ['detail' => $section !== 'overview'])
                        </section>
                    @endif
                @endforeach
                @if($section === 'overview')</div>@endif
            @endforeach
        </main>
    </div>
    <dialog x-ref="finder" class="finder" aria-label="Поиск компонентов" @click.self="$el.close()"
        @keydown.down.prevent="move(1)" @keydown.up.prevent="move(-1)">
        <div>
            <div class="flex items-center gap-3 p-5">
                <x-ui.icon name="search"/>
                <input autofocus placeholder="Найти компонент" aria-label="Найти компонент" x-model="query" @input="selected = 0" @keydown.enter.prevent="choose()">
                <button class="icon-btn" @click="$refs.finder.close()" aria-label="Закрыть"><x-ui.icon name="x"/></button>
            </div>
            <div class="results" x-ref="results">
                @foreach($sections as $slug => [$name, $icon])
                    <a href="{{ route('kit', $slug === 'overview' ? [] : [$slug]) }}"
                       data-key="{{ $name }} {{ $slug }}" x-show="matches($el.dataset.key)" :class="{'selected': active($el)}">
                        <x-ui.icon :name="$icon"/> {{ $name }}
                    </a>
                @endforeach
                <p class="p-4" x-show="!results.length">Ничего не найдено</p>
            </div>
        </div>
    </dialog>
    <div class="toast" role="status" x-cloak x-show="message" x-transition.opacity x-text="message"></div>
</body>
</html>
