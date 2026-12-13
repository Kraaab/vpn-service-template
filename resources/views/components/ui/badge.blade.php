@props(['color' => 'accent'])
<span {{ $attributes->class('badge') }} style="--status: var(--{{ $color }})">{{ $slot }}</span>
