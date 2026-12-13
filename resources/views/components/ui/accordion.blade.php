@props(['title'])
<details {{ $attributes }}>
    <summary>{{ $title }} <x-ui.icon name="chevron-down" :size="18"/></summary>
    <p>{{ $slot }}</p>
</details>
