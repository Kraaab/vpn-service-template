@props(['variant' => 'primary', 'icon' => null, 'end' => null, 'loading' => false])
<button {{ $attributes->merge(['type' => 'button'])->class(['btn', 'btn-'.$variant]) }}
    @if($loading) disabled aria-busy="true" @endif>
    @if($loading)
        <x-ui.icon name="loader-circle" class="animate-spin" :size="18"/>
    @elseif($icon)
        <x-ui.icon :name="$icon" :size="18"/>
    @endif
    {{ $slot }}
    @if($end)<x-ui.icon :name="$end" :size="18"/>@endif
</button>
