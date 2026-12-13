<div class="type-specimen">
    <span>Аа</span>
    <div><strong>Manrope</strong><p>Regular · Medium · Bold</p></div>
</div>
@if($detail)
    <div class="type-list">
        @foreach([[40, 750, 'Заголовок страницы'], [24,700,'Заголовок раздела'], [18,700,'Название карточки'], [16,500,'Основной текст'], [14,400,'Подпись к полю']] as [$size,$weight,$label])
            <div class="flex flex-wrap items-baseline justify-between gap-3">
                <span style="font-size:{{ $size }}px;font-weight:{{ $weight }}">{{ $label }}</span>
                <code>{{ $size }} px / {{ $weight }}</code>
            </div>
        @endforeach
    </div>
@endif
