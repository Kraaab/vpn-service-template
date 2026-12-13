<x-ui.card>
    <div class="row justify-between"><strong>Подписка Plus</strong> <x-ui.badge>Активна</x-ui.badge></div>
    <p>До 15 января 2027 г. · 2 из 5 устройств</p>
</x-ui.card>
<p class="hint">Демонстрационные данные</p>
@if($detail)
    <div class="mt-7 stack" x-data="{empty:false}">
        <x-ui.switch x-model="empty">Пустой список</x-ui.switch>
        <x-ui.card>
            <strong>Мои устройства</strong>
            <p x-show="empty">Устройств пока нет</p>
            <div x-show="!empty" class="stack">
                <div class="row"><x-ui.icon name="laptop"/> MacBook Air · macOS <small class="ml-auto">Сегодня, 12:45</small></div>
                <div class="row"><x-ui.icon name="smartphone"/> Pixel 8 · Android <small class="ml-auto">Вчера, 18:20</small></div>
            </div>
        </x-ui.card>
    </div>
@endif
