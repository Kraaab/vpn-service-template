<div x-data="{tab:'Обзор'}" class="stack">
    <nav class="tabs" aria-label="Пример меню кабинета">
        @foreach(['Обзор', 'Устройства'] as $name)
            <button :aria-pressed="tab === '{{ $name }}'" @click="tab = '{{ $name }}'">{{ $name }}</button>
        @endforeach
    </nav>
    <p x-text="tab === 'Обзор' ? 'Подписка Plus · Активна' : 'MacBook Air · Pixel 8'"></p>
    @if($detail)
        <h3>Хлебные крошки</h3>
        <div class="row"><a href="{{ route('kit') }}">Обзор</a><x-ui.icon name="chevron-right" :size="16"/> Навигация</div>
    @endif
</div>
