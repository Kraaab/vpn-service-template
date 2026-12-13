<div x-data="authDemo">
    <div class="row">
        @foreach($detail ? ['login','register','verify','forgot','sent','expired','reset','done'] : ['login','register'] as $mode)
            <x-ui.button :variant="$loop->first ? 'primary' : 'secondary'" @click="open('{{ $mode }}')" x-text="titles.{{ $mode }}"/>
        @endforeach
    </div>
    <p class="hint">Деморежим · Вводите только тестовые данные</p>
    <x-ui.dialog x-ref="modal" aria-labelledby="modal-heading" @close="clear()">
        <h2 id="modal-heading" x-text="titles[mode]"></h2>
        <p class="hint mb-6">Демо · Данные остаются в браузере, письма не отправляются.</p>
        <form x-ref="form" @submit.prevent="submit()" novalidate class="stack" autocomplete="off">
            <div x-show="['login','register','forgot'].includes(mode)">
                <x-ui.field label="Email" type="email" placeholder="name@example.com" icon="mail" x-model="email" name="email" error="errors.email" x-on:input="errors.email = ''"/>
            </div>
            <div x-show="['login','register','reset'].includes(mode)">
                <x-ui.field label="Пароль" type="password" placeholder="Не менее 8 символов" icon="lock-keyhole" x-model="password" name="password" error="errors.password" x-on:input="errors.password = ''" autocomplete="new-password"/>
            </div>
            <div x-show="mode === 'reset'">
                <x-ui.field label="Повторите пароль" type="password" x-model="repeat" name="repeat" error="errors.repeat" x-on:input="errors.repeat = ''" autocomplete="new-password"/>
            </div>
            <button type="button" x-show="mode === 'login'" class="text-link self-start" @click="go('forgot')">Забыли пароль?</button>
            <p x-show="mode === 'verify'">Перейдите по ссылке из письма, чтобы подтвердить адрес.</p>
            <p x-show="mode === 'sent'">Если такой аккаунт есть, на почту придёт ссылка для сброса пароля.</p>
            <p x-show="mode === 'expired'">Запросите новую ссылку для восстановления пароля.</p>
            <p role="status" x-show="resent">Повторная отправка выполнена в деморежиме.</p>
            <x-ui.button type="submit" x-text="actions[mode]"/>
            <button type="button" class="text-link" x-show="mode === 'login'" @click="go('register')">Создать аккаунт</button>
            <button type="button" class="text-link" x-show="!['login','done'].includes(mode)" @click="go('login')">Вернуться ко входу</button>
        </form>
    </x-ui.dialog>
</div>
