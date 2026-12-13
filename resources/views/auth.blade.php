@php
    $initial = request()->query('auth');
    $endpoints = auth()->check()
        ? array_fill_keys(['verify', 'expired', 'resent'], route('verification.send'))
        : ['login' => route('login'), 'register' => route('register')];
@endphp
<div x-data="access" data-initial="{{ is_string($initial) && isset($endpoints[$initial]) ? $initial : '' }}"
     @open-auth.window="open($event.detail)">
    <x-ui.dialog x-ref="dialog" aria-labelledby="access-title" @close="close()">
        <h2 id="access-title" x-text="titles[mode]"></h2>
        <form x-ref="form" method="post" :action="(@js($endpoints))[mode]" @submit.prevent="send" class="access-form">
            @csrf
            @guest
            <div>
                <x-ui.field name="email" label="Электронная почта" type="email" icon="mail"
                    autocomplete="email" placeholder="name@example.com" required maxlength="254"
                    error="errors.email?.[0]" x-on:input="email = $el.value; errors.email = null"/>
            </div>
            <div>
                <x-ui.field name="password" label="Пароль" type="password" icon="lock-keyhole"
                    required minlength="8" maxlength="72" placeholder="Не менее 8 символов"
                    x-bind:autocomplete="mode === 'login' ? 'current-password' : 'new-password'"
                    error="errors.password?.[0]" x-on:input="errors.password = null"/>
            </div>
            @else
                <p x-show="mode === 'expired'">Срок действия ссылки истёк или она неверна. Запросите новое письмо.</p>
                <p x-show="mode !== 'expired'">Откройте письмо, отправленное на <strong>{{ auth()->user()->email }}</strong>, и подтвердите адрес для входа в кабинет.</p>
                <p x-show="mode === 'resent'" role="status">Новое письмо отправлено.</p>
                @if(app()->isLocal() && config('mail.default') === 'array')
                    <small>Локальный ящик · storage/app/private/mailbox</small>
                @endif
            @endguest
            <p class="form-error" role="alert" x-show="errors.form" x-text="errors.form?.[0]"></p>
            <x-ui.button type="submit" x-bind:disabled="sending" x-text="sending ? 'Подождите…' : actions[mode]"/>
            <button type="button" class="text-link" x-show="mode === 'login'" @click="change('register')">Создать аккаунт</button>
            <button type="button" class="text-link" x-show="mode === 'register'" @click="change('login')">Уже есть аккаунт? Войти</button>
        </form>
        @auth
            <form method="post" action="{{ route('logout') }}" class="mt-4 text-center">
                @csrf
                <button class="text-link">Выйти</button>
            </form>
        @endauth
    </x-ui.dialog>
</div>
