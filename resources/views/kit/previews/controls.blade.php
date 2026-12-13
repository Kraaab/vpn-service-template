<div class="stack">
    <x-ui.switch checked>Автоподключение</x-ui.switch>
    <x-ui.switch>Уведомления</x-ui.switch>
    <div class="row">
        <label><input type="checkbox" checked> Запомнить меня</label>
        <label><input type="radio" name="location" checked> Авто</label>
        <label><input type="radio" name="location"> Вручную</label>
    </div>
    @if($detail)<x-ui.switch disabled>Недоступно</x-ui.switch>@endif
</div>
