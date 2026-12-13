@props(['selected' => null])
<section class="platforms" id="devices">
    <h2>{{ $selected ? __('Другие платформы') : __('На ваших устройствах') }}</h2>
    <ul>
        @foreach(config('downloads') as $slug => $download)
            @continue($selected === $slug)
            <li>
                <a href="{{ route('download.show', $slug) }}">
                    <x-platform-icon :platform="$slug"/>{{ $download['name'] }}<x-ui.icon name="arrow-up-right" :size="17"/>
                </a>
            </li>
        @endforeach
    </ul>
</section>
