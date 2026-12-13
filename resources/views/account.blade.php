<x-site title="Личный кабинет">
    <div class="wrap reading">
        <h1>Личный кабинет</h1>
        <p>{{ auth()->user()->email }}</p>
        <form action="{{ route('logout') }}" method="POST" class="mt-6">
            @csrf
            <x-ui.button variant="secondary" type="submit">Выйти</x-ui.button>
        </form>
    </div>
</x-site>
