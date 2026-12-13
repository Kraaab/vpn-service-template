@auth
    <a class="btn btn-primary" href="{{ route('account') }}">{{ __('Личный кабинет') }} <x-ui.icon name="arrow-right"/></a>
@else
    <a class="btn btn-primary" @click.prevent="$dispatch('open-auth','register')" href="{{ route('home', ['auth' => 'register']) }}">{{ __('Создать аккаунт') }} <x-ui.icon name="arrow-right"/></a>
@endauth
