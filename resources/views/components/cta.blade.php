@auth
    <a class="btn btn-primary" href="{{ url('/account') }}">Личный кабинет <x-ui.icon name="arrow-right"/></a>
@else
    <a class="btn btn-primary" href="{{ route('home', ['auth' => 'register']) }}">Создать аккаунт <x-ui.icon name="arrow-right"/></a>
@endauth
