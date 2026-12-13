<div class="stack" x-data="{ invalid: false }">
    <x-ui.field label="Электронная почта" type="email" placeholder="name@example.com" icon="mail"
        autocomplete="off" error="invalid ? 'Проверьте адрес почты' : ''" x-on:blur="invalid = !$el.validity.valid" x-on:input="invalid = false"/>
    <x-ui.field label="Пароль" type="password" placeholder="Введите пароль" icon="lock-keyhole" autocomplete="new-password"/>
    @if($detail)
        <x-ui.field label="С ошибкой" type="email" value="user@" icon="mail" error="'Укажите адрес целиком'"/>
        <x-ui.field label="Недоступное поле" value="demo@example.com" disabled/>
    @endif
</div>
