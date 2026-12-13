<a class="brand" href="{{ route('kit') }}">
    <img src="{{ asset(config('brand.logo')) }}" alt="" width="36" height="36">
    {{ config('brand.name') }}
</a>
<nav aria-label="Разделы каталога">
    @foreach($groups as $title => $items)
        @if($title)<h2>{{ $title }}</h2>@endif
        @foreach($items as $slug => [$name, $icon])
            <a href="{{ route('kit', $slug === 'overview' ? [] : [$slug]) }}"
               @if($slug === $section) aria-current="page" @endif>
                <x-ui.icon :name="$icon" :size="19"/> {{ $name }}
            </a>
        @endforeach
    @endforeach
</nav>
<a class="repo" href="{{ config('brand.repository') }}" target="_blank" rel="noopener">
    <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 .7a11.6 11.6 0 0 0-3.66 22.6c.58.1.8-.25.8-.56v-2.16c-3.23.7-3.91-1.37-3.91-1.37-.53-1.34-1.3-1.7-1.3-1.7-1.05-.72.08-.71.08-.71 1.17.08 1.78 1.2 1.78 1.2 1.03 1.78 2.71 1.27 3.37.97.1-.75.4-1.27.74-1.56-2.58-.29-5.29-1.29-5.29-5.73 0-1.27.45-2.3 1.2-3.12-.12-.29-.52-1.47.11-3.07 0 0 .98-.31 3.2 1.19a11 11 0 0 1 5.82 0c2.22-1.5 3.19-1.19 3.19-1.19.64 1.6.23 2.78.12 3.07.74.82 1.19 1.85 1.19 3.12 0 4.45-2.72 5.43-5.3 5.72.42.36.79 1.07.79 2.16v3.18c0 .31.21.67.8.56A11.6 11.6 0 0 0 12 .7Z"/>
    </svg>
    GitHub <x-ui.icon class="ml-auto" name="arrow-up-right" :size="17"/>
</a>
