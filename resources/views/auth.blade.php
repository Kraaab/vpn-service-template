@php
    $initial = request()->query('auth');
    $endpoints = auth()->check()
        ? array_fill_keys(['verify', 'expired', 'resent'], route('verification.send'))
        : ['login' => route('login'), 'register' => route('register')];
    $endpoints['forgot'] = $endpoints['sent'] = route('password.email');
    $endpoints['reset'] = route('password.update');
    $initial = is_string($initial) && ((isset($endpoints[$initial]) && $initial !== 'sent') || in_array($initial, ['invalid', 'done'])) ? $initial : '';
    if ($initial === 'reset' && !session()->has('reset')) {
        $initial = 'invalid';
    }
    $copy = [
        'titles' => [
            'forgot' => __('Восстановление пароля'),
            'sent' => __('Проверьте почту'),
            'reset' => __('Новый пароль'),
            'invalid' => __('Ссылка устарела'),
            'done' => __('Пароль изменён'),
            'verify' => __('Проверьте почту'),
            'expired' => __('Ссылка устарела'),
            'resent' => __('Проверьте почту'),
            'login' => __('Вход'),
            'register' => __('Регистрация'),
        ],
        'actions' => [
            'wait' => __('Подождите…'),
            'forgot' => __('Отправить ссылку'),
            'sent' => __('Отправить ещё раз'),
            'reset' => __('Сохранить пароль'),
            'invalid' => __('Запросить ссылку'),
            'done' => __('Войти'),
            'verify' => __('Отправить ещё раз'),
            'expired' => __('Запросить ссылку'),
            'resent' => __('Отправить ещё раз'),
            'login' => __('Войти'),
            'register' => __('Создать аккаунт'),
        ],
        'messages' => [
            'throttled' => __('Слишком много попыток. Попробуйте через минуту.'),
            'expired' => __('Сеанс истёк. Обновите страницу.'),
            'failed' => __('Не удалось выполнить запрос. Попробуйте позже.'),
            'offline' => __('Проверьте соединение и попробуйте ещё раз.'),
        ],
    ];
@endphp
<div x-data="access(@js($copy))" data-initial="{{ $initial }}" @open-auth.window="open($event.detail)">
    <x-ui.dialog x-ref="dialog" aria-labelledby="access-title" @close="close()">
        <h2 id="access-title" x-text="titles[mode]"></h2>
        @guest
            <x-social/>
        @endguest
        <form x-ref="form" method="post" :action="(@js($endpoints))[mode] || null" @submit.prevent="send" class="access-form">
            @csrf
            <p x-show="mode === 'forgot'">{{ __('Введите адрес почты, указанный при регистрации.') }}</p>
            <p x-show="mode === 'sent'" role="status">{{ __('Если такой аккаунт есть, на почту придёт ссылка для сброса пароля. Новую ссылку можно запросить через минуту.') }}</p>
            <p x-show="mode === 'invalid'">{{ __('Эта ссылка недействительна или уже использована. Запросите новое письмо.') }}</p>
            @if(session()->has('reset'))
                <p x-show="mode === 'reset'">{{ __('Аккаунт') }} · {{ session('reset.email') }}</p>
                <input type="hidden" name="reset_id" value="{{ session('reset.id') }}" x-bind:disabled="mode !== 'reset'">
            @endif
            <p x-show="mode === 'done'">{{ __('Теперь вы можете войти с новым паролем.') }}</p>
            <div x-show="['login','register','forgot'].includes(mode)">
                <x-ui.field name="email" label="Электронная почта" type="email" icon="mail"
                    autocomplete="email" placeholder="name@example.com" required maxlength="254"
                    x-bind:disabled="!['login','register','forgot','sent'].includes(mode)"
                    error="errors.email?.[0]" x-on:input="email = $el.value; errors.email = null"/>
            </div>
            @auth
                <p x-show="mode === 'expired'">{{ __('Срок действия ссылки истёк или она неверна. Запросите новое письмо.') }}</p>
                <p x-show="['verify','resent'].includes(mode)">{{ __('Откройте письмо, отправленное на') }} <strong>{{ auth()->user()->email }}</strong>{{ __(', и подтвердите адрес для входа в кабинет.') }}</p>
                <p x-show="mode === 'resent'" role="status">{{ __('Новое письмо отправлено.') }}</p>
            @endauth
            <div x-show="needsPassword">
                <x-ui.field name="password" label="Пароль" type="password" icon="lock-keyhole"
                    required minlength="8" maxlength="72" :placeholder="__('Не менее 8 символов')"
                    x-bind:disabled="!needsPassword"
                    x-bind:autocomplete="mode === 'login' ? 'current-password' : 'new-password'"
                    error="errors.password?.[0]" x-on:input="errors.password = null"/>
            </div>
            <div x-show="mode === 'reset'">
                <x-ui.field name="password_confirmation" label="Повторите пароль" type="password" icon="lock-keyhole"
                    required minlength="8" maxlength="72" autocomplete="new-password" x-bind:disabled="mode !== 'reset'"
                    error="errors.password_confirmation?.[0]" x-on:input="errors.password_confirmation = null"/>
            </div>
            @if(app()->isLocal() && config('mail.default') === 'array')
                <small x-show="['sent','verify','resent'].includes(mode)">{{ __('Локальный ящик') }} · storage/app/private/mailbox</small>
            @endif
            <button type="button" class="text-link self-start" x-show="mode === 'login'" @click="change('forgot')">{{ __('Забыли пароль?') }}</button>
            <p class="form-error" role="alert" x-show="errors.form" x-text="errors.form?.[0]"></p>
            <x-ui.button type="submit" x-bind:disabled="sending" x-text="sending ? actions.wait : actions[mode]"/>
            @guest
                <div class="registration-docs" x-show="mode === 'register'">
                    <a href="{{ route('documents.terms') }}" target="_blank" rel="noopener">{{ __('Условия использования') }}</a>
                    · <a href="{{ route('documents.privacy') }}" target="_blank" rel="noopener">{{ __('Конфиденциальность') }}</a>
                </div>
                <button type="button" class="text-link" x-show="mode === 'login'" @click="change('register')">{{ __('Создать аккаунт') }}</button>
                <button type="button" class="text-link" x-show="!['login','done'].includes(mode)" @click="change('login')">{{ __('Вернуться ко входу') }}</button>
            @endguest
        </form>
        @auth
            <form method="post" action="{{ route('logout') }}" class="mt-4 text-center">
                @csrf
                <button class="text-link">{{ __('Выйти') }}</button>
            </form>
        @endauth
    </x-ui.dialog>
</div>
