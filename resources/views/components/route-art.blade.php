<svg class="route-art" viewBox="0 0 1200 260" aria-hidden="true" focusable="false" fill="none">
    <defs>
        <linearGradient id="titanium">
            <stop stop-color="#6b8895"/><stop offset=".04" stop-color="#203440"/>
            <stop offset=".47" stop-color="#0e1c2a"/><stop offset=".5" stop-color="#324954"/>
            <stop offset=".53" stop-color="#1b343e"/><stop offset=".96" stop-color="#0b1722"/>
            <stop offset="1" stop-color="#72939d"/>
        </linearGradient>
        <linearGradient id="enamel" x2="0.8" y2="1">
            <stop stop-color="#53717c"/><stop offset=".48" stop-color="#243947"/><stop offset="1" stop-color="#101c29"/>
        </linearGradient>
        <linearGradient id="window" x2="1" y2=".6">
            <stop stop-color="#07111f"/><stop offset=".64" stop-color="#102937"/><stop offset="1" stop-color="#257176"/>
        </linearGradient>
        <linearGradient id="edge" x2=".6" y2="1">
            <stop stop-color="#b3d2e3"/><stop offset=".58" stop-color="#344b5c"/><stop offset="1" stop-color="#7aabb1"/>
        </linearGradient>
        <radialGradient id="halo">
            <stop stop-color="currentColor" stop-opacity=".38"/><stop offset="1" stop-color="currentColor" stop-opacity="0"/>
        </radialGradient>
        <radialGradient id="ocean" cx=".35" cy=".29" r=".75">
            <stop stop-color="#316880"/><stop offset=".48" stop-color="#163444"/>
            <stop offset=".86" stop-color="#0e1929"/><stop offset="1" stop-color="#4ca7af"/>
        </radialGradient>
        <pattern id="land-dots" width="3" height="3" patternUnits="userSpaceOnUse">
            <circle cx="1.5" cy="1.5" r="1.13" fill="#abece6"/>
        </pattern>
        <pattern id="keys" width="9" height="7" patternUnits="userSpaceOnUse">
            <rect width="7.5" height="5.6" rx="1" fill="#0b1723" stroke="#69818c" stroke-width=".5"/>
        </pattern>
        <clipPath id="earth-rim"><circle r="65"/></clipPath>
        <path id="rack-face" d="M-83 -4 Q-90 0 -83 4 L-8 43 Q0 47 8 43 L83 4 Q90 0 83 -4 L8 -43 Q0 -47 -8 -43Z"/>
        <g id="server-layer">
            <path d="M-86.5 0V18Q-86.5 21 -83 23L-8 62Q0 66 8 62L83 23Q86.5 21 86.5 18V0Z" fill="url(#titanium)" stroke="#497481"/>
            <path d="M-82 21L-7 60Q0 64 7 60L82 21" stroke="#4cf7cb" stroke-width="2.5"/>
            <use href="#rack-face" fill="url(#enamel)" stroke="url(#edge)"/>
            <path d="M-72 17l26 13m-26 -9 26 13" stroke="#08131d" stroke-width="2"/>
            <path d="M65 21v3m5 -6v3m5 -6v3" stroke="#95ffe1" stroke-width="2" stroke-linecap="round"/>
        </g>
        <path id="vpn-link" pathLength="100" d="M200 160C365 160 360 94 485 126S565 162 600 162S670 182 766 139S924 160 1000 160"/>
        <path id="direct-link" pathLength="100" d="M200 160Q600 76 1000 160"/>
    </defs>

    {{-- Contours behind the network --}}
    <g class="route-contours" stroke="currentColor" stroke-width=".9">
        <path id="contour" d="M-100 68C160 -14 204 208 388 71S626 190 786 90S970 -20 1111 75S1260 42 1300 0"/>
        @for($line = 1; $line <= 16; $line++)
            <use href="#contour" transform="translate({{ $line * -2 }} {{ $line * 9 }}) skewX({{ $line * 1.5 }})"/>
        @endfor
    </g>

    <g class="route-relay">
        <use href="#vpn-link" stroke="currentColor" opacity=".09" stroke-width="24"/>
        <use href="#vpn-link" stroke="currentColor" opacity=".25" stroke-width="7"/>
        <use href="#vpn-link" stroke="currentColor" stroke-width="2"/>
        <use href="#vpn-link" class="route-packets" stroke="#e2fff9" stroke-width="5"/>
    </g>
    <g class="route-direct">
        <use href="#direct-link" stroke="currentColor" stroke-width="2" stroke-dasharray=".8 .65"/>
        <use href="#direct-link" class="route-packets" stroke="currentColor" stroke-width="5"/>
    </g>

    {{-- Laptop --}}
    <g transform="translate(200 155)">
        <g class="route-object">
            <ellipse cy="28" rx="158" ry="76" fill="url(#halo)"/>
            <ellipse cy="29" rx="130" ry="57" stroke="currentColor" opacity=".25"/>
            <ellipse cy="29" rx="108" ry="47" fill="#0c141c" opacity=".64"/>
            <path d="M-99 -84Q-100 -95 -90 -98L21 -137Q30 -140 32 -130L38 -31L-93 17Z" fill="url(#titanium)" stroke="url(#edge)" stroke-width="2"/>
            <g transform="matrix(1 -.35 .06 1 -94 -93)">
                <rect width="122" height="102" rx="6" fill="#090f17" stroke="#4e717e"/>
                <rect x="5" y="6" width="112" height="88" rx="2" fill="url(#window)"/>
                <circle cx="61" cy="3" r="1" fill="#98bcc5"/>
                <circle cx="61" cy="47" r="26" fill="url(#halo)"/>
                <path d="M61 24L80 32V48Q80 60 61 71Q42 60 42 48V32Z" fill="#0e2732" stroke="currentColor" stroke-width="2"/>
                <path class="route-relay" d="M52 47L59 54L71 40" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                <path class="route-direct" d="M61 37V49M61 56V57" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                <path d="M45 81H77" stroke="#cedfe6" stroke-width="2" stroke-linecap="round"/>
            </g>
            <path d="M-93 12L37 -33L107 9V16L-25 64Q-29 65 -34 62L-93 21Z" fill="url(#titanium)" stroke="#688691"/>
            <path d="M-93 12L37 -33L107 9L-26 57Q-30 58 -34 55Z" fill="url(#enamel)" stroke="url(#edge)" stroke-width="1.5"/>
            <g transform="matrix(1 -.35 .98 .63 -78 13)">
                <rect width="113" height="36" rx="2" fill="url(#keys)"/>
                <rect x="37" y="40" width="39" height="17" rx="2" fill="#213544" stroke="#6b8491"/>
            </g>
        </g>
    </g>
    {{-- Aurora relay --}}
    <g transform="translate(600 144)">
        <g class="route-relay route-object">
            <ellipse rx="198" ry="119" fill="url(#halo)"/>
            <ellipse cy="41" rx="128" ry="58" stroke="currentColor" opacity=".32"/>
            <ellipse cy="41" rx="112" ry="50" stroke="currentColor" opacity=".55" stroke-dasharray="2 6"/>
            <use href="#server-layer" y="11"/>
            <use href="#server-layer" y="-17"/>
            <use href="#server-layer" y="-45"/>
            <use href="#rack-face" y="-45" fill="url(#halo)" stroke="currentColor"/>
            <image href="{{ asset(config('brand.logo')) }}" x="-25" y="-25" width="50" height="50" transform="translate(0 -45) scale(1.35 .83) rotate(-34)"/>
        </g>
        <g class="route-direct" transform="translate(0 -24)">
            <circle r="29" fill="#131e2a" stroke="currentColor"/>
            <path d="M-13 0H13M4 -9L13 0L4 9" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </g>
    </g>
    {{-- Destination --}}
    <g transform="translate(1000 119)">
        <g class="route-object">
            <ellipse cy="28" rx="155" ry="110" fill="url(#halo)"/>
            <ellipse cy="65" rx="114" ry="50" stroke="currentColor" opacity=".25"/>
            <ellipse cy="65" rx="84" ry="33" fill="#0e1924" stroke="#4b747e"/>
            <ellipse cy="63" rx="73" ry="28" stroke="currentColor" stroke-opacity=".5"/>
            <circle r="65" fill="url(#ocean)" stroke="#90d5db" stroke-width="1.5"/>
            <g clip-path="url(#earth-rim)" transform="rotate(13)">
                <g stroke="#7ccad5" opacity=".4">
                    <ellipse rx="28" ry="65"/><ellipse rx="53" ry="65"/>
                    <ellipse rx="65" ry="24"/><ellipse rx="65" ry="46"/>
                    <path d="M0 -65V65M-65 0H65"/>
                </g>
                <path fill="url(#land-dots)" d="M-5 -54L11 -62L54 -52L69 -18L55 -7L43 -10L33 13L20 -6L13 -10L25 5L13 11L4 -7L-17 -9L-12 -21L-4 -28L2 -24L9 -31L-2 -34L-8 -25L-12 -36L-1 -47Z
                    M-17 -6L4 -5L14 12L23 10L10 28L9 37L-2 53L-10 45L-12 30L-18 25L-29 25L-38 12L-33 0Z
                    M-67 -38L-52 -52L-36 -50L-42 -37L-54 -29L-50 -17L-63 -10Z
                    M-68 20L-53 26L-47 34L-46 60H-67ZM45 38L59 29L67 41L53 50L43 48Z"/>
            </g>
            <path d="M-65 -3C-115 35 -66 55 18 20S105 -41 60 -34" stroke="currentColor" stroke-width="1.8"/>
            <circle cx="54" cy="3" r="4" fill="#eaffff"/>
        </g>
    </g>
</svg>
