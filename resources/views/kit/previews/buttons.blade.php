<div class="stack" x-data="{busy: false}">
    <div class="row">
        <x-ui.button end="arrow-right" @click="notify('Основная кнопка нажата')">Основная</x-ui.button>
        <x-ui.button variant="secondary" @click="notify('Вторичная кнопка нажата')">Вторичная</x-ui.button>
        <x-ui.button variant="ghost" @click="notify('Текстовая кнопка нажата')">Текстовая</x-ui.button>
    </div>
    <div class="row">
        <x-ui.button icon="download" @click="busy = true; setTimeout(() => busy = false, 1500)" x-show="!busy">Скачать</x-ui.button>
        <x-ui.button loading x-cloak x-show="busy">Загрузка</x-ui.button>
        <x-ui.button variant="secondary" icon="plus" aria-label="Добавить" @click="notify('Кнопка с иконкой нажата')" />
        <x-ui.button disabled>Недоступна</x-ui.button>
    </div>
    @if($detail)
        <h3>Состояния</h3>
        <div class="row">
            <x-ui.button class="hovered" @click="notify('Наведение')">Наведение</x-ui.button>
            <x-ui.button class="focused" @click="notify('Фокус')">Фокус</x-ui.button>
            <x-ui.button class="pressed" @click="notify('Нажатие')">Нажатие</x-ui.button>
            <x-ui.button loading>Загрузка</x-ui.button>
        </div>
        <h3>Ссылка</h3>
        <a class="text-link" href="{{ route('kit','dialogs') }}">Открыть диалоги →</a>
    @endif
</div>
