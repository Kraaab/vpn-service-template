@php
    $icons = ['shield-check','globe','lock-keyhole','zap','wifi','monitor','smartphone','user','settings','bell',
              'mail','eye','eye-off','refresh-cw','check','laptop','menu','layers','sun','moon','type','tag','palette','download','search','arrow-right','share-2','plus','circle-check','power'];
@endphp
<div class="icon-grid">
    @foreach(array_slice($icons, 0, $detail ? null : 10) as $glyph)
        <button type="button" title="Скопировать {{ $glyph }}" @click="copy('{{ $glyph }}')">
            <x-ui.icon :name="$glyph" :size="24" />
            @if($detail)<code>{{ $glyph }}</code>@endif
        </button>
    @endforeach
</div>
@if($detail)<p class="hint">Lucide · Нажмите на иконку, чтобы скопировать её имя.</p>@endif
