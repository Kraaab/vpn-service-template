@php
    $colors = ['accent'=>'Акцент','blue'=>'Информация','purple'=>'Дополнительный','amber'=>'Внимание','danger'=>'Ошибка',
               'ink'=>'Текст','muted'=>'Подсказки','quiet'=>'Иконки','stroke'=>'Граница','canvas'=>'Фон'];
@endphp
<div class="palette">
    @foreach($colors as $token => $title)
        <button type="button" class="tone" @click="copy(color('{{ $token }}'))"
            :title="'Скопировать ' + color('{{ $token }}')" aria-label="Скопировать цвет «{{ $title }}»">
            <span style="background:var(--{{ $token }})"></span>
            @if($detail)
                <strong>{{ $title }}</strong>
                <code x-text="color('{{ $token }}')"></code>
            @endif
        </button>
    @endforeach
</div>
@if($detail)<p class="hint">Нажмите на образец, чтобы скопировать HEX-код текущей темы.</p>@endif
