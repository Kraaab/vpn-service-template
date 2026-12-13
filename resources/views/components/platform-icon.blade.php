@props(['platform'])
<svg viewBox="0 0 24 24" fill="currentColor" width="23" height="23" aria-hidden="true">
    @switch($platform)
        @case('windows')
            <path d="M2 2h9.3v9.3H2zM12.7 2H22v9.3h-9.3zM2 12.7h9.3V22H2zm10.7 0H22V22h-9.3z"/>
            @break
        @case('macos')
            <path d="M16.8 1c.1 2.7-2 5.2-4.7 5.1C12 3.8 14.2 1.3 16.8 1Zm3.8 7.7c-4.1 2.4-3.5 7.3.6 9-1 2.5-2.9 5.5-4.9 5.3-1.6-.1-2.2-1.3-4.4-1.1-1.8.1-2.7 1.5-4.1 1-3.9-1.3-7-10.5-3.7-14.4 2.9-3.6 6.1-1.5 8-1 1.5.4 5.3-3.3 8.5 1.2Z"/>
            @break
        @case('ios')
            <rect x="5.6" y="1.7" width="12.8" height="20.6" rx="3" stroke="currentColor" stroke-width="1.8" fill="none"/>
            <rect x="10" y="3.6" width="4" height="1.6" rx=".8"/>
            <rect x="9" y="19" width="6" height="1" rx=".5"/>
            @break
        @case('android')
            <path fill-rule="evenodd" d="M1 18a11 11 0 0 1 5.5-9.5L4 4.2l1.2-.7L7.8 8a11 11 0 0 1 8.4 0l2.6-4.5 1.2.7-2.5 4.3A11 11 0 0 1 23 18Zm5-5a1.1 1.1 0 1 0 2.2 0A1.1 1.1 0 1 0 6 13Zm9.8 0a1.1 1.1 0 1 0 2.2 0 1.1 1.1 0 1 0-2.2 0Z"/>
    @endswitch
</svg>
