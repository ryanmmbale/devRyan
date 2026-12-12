@props([
    // `page` fills the viewport behind the card; `card` is the band inside it.
    'variant' => 'page',
])

{{--
    The night-sky landscape from the sign-in design. Colours are literal: this
    is artwork with its own internal contrast, not a surface that should invert
    with the theme.
--}}
@if ($variant === 'card')
    <svg viewBox="0 0 440 280" preserveAspectRatio="xMidYMid slice" aria-hidden="true" {{ $attributes->class(['absolute inset-0 block size-full']) }}>
        <rect width="440" height="280" fill="#7A0B10" />
        <rect y="126" width="440" height="154" fill="#8E1419" />
        <rect y="174" width="440" height="106" fill="#A3262C" />
        <circle cx="330" cy="90" r="32" fill="#F5A27A" />

        <circle class="sky-twinkle" cx="40" cy="40" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="120" cy="80" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="210" cy="30" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="390" cy="60" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="260" cy="100" r="1.2" fill="#FFF7F0" />

        <path class="sky-shoot" d="M380 40 l-60 33" stroke="#FFF7F0" stroke-width="2" stroke-linecap="round" />
        <path class="sky-shoot s1" d="M200 70 l-40 22" stroke="#FFF7F0" stroke-width="2" stroke-linecap="round" />
        <path class="sky-shoot s2" d="M300 20 l-30 16" stroke="#FFF7F0" stroke-width="2" stroke-linecap="round" />

        <path d="M-30 280 Q61 189 110 140 L110 280 Z" fill="#B3123B" />
        <path d="M110 140 Q173 182 250 280 L110 280 Z" fill="#F5A27A" />
        <path d="M150 280 Q260 170 320 110 L320 280 Z" fill="#B3123B" />
        <path d="M320 110 Q396 161 490 280 L320 280 Z" fill="#F5A27A" />

        <path d="M-80 280 Q-8 228 30 200 L30 280 Z" fill="#8E1419" />
        <path d="M30 200 Q80 224 140 280 L30 280 Z" fill="#E86A33" />
        <path d="M100 280 Q184 222 230 190 L230 280 Z" fill="#8E1419" />
        <path d="M230 190 Q288 217 360 280 L230 280 Z" fill="#E86A33" />
        <path d="M310 280 Q388 228 430 200 L430 280 Z" fill="#8E1419" />
        <path d="M430 200 Q484 224 550 280 L430 280 Z" fill="#E86A33" />

        <path d="M10 280 Q94 260 140 250 L140 280 Z" fill="#5E0609" />
        <path d="M140 250 Q198 259 270 280 L140 280 Z" fill="#C9531F" />
        <path d="M240 280 Q318 257 360 245 L360 280 Z" fill="#5E0609" />
        <path d="M360 245 Q414 256 480 280 L360 280 Z" fill="#C9531F" />
    </svg>
@else
    <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" {{ $attributes->class(['absolute inset-0 block size-full']) }}>
        <rect width="1440" height="900" fill="#7A0B10" />
        <rect y="405" width="1440" height="495" fill="#8E1419" />
        <rect y="558" width="1440" height="342" fill="#A3262C" />
        <circle cx="1100" cy="260" r="70" fill="#F5A27A" />

        <circle class="sky-twinkle" cx="120" cy="80" r="2" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="260" cy="160" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="420" cy="60" r="2" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="610" cy="130" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="820" cy="70" r="2" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="990" cy="150" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="1150" cy="90" r="2" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="1330" cy="140" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="1380" cy="50" r="2" fill="#FFF7F0" />
        <circle class="sky-twinkle t2" cx="540" cy="220" r="1.5" fill="#FFF7F0" />
        <circle class="sky-twinkle" cx="1060" cy="240" r="1.5" fill="#FFF7F0" />

        <path class="sky-shoot" d="M1240 120 l-90 50" stroke="#FFF7F0" stroke-width="2" stroke-linecap="round" />
        <path class="sky-shoot s1" d="M700 60 l-70 38" stroke="#FFF7F0" stroke-width="2" stroke-linecap="round" />
        <path class="sky-shoot s2" d="M400 180 l-60 33" stroke="#FFF7F0" stroke-width="2" stroke-linecap="round" />

        <path d="M-40 900 Q155 594 260 430 L260 900 Z" fill="#B3123B" />
        <path d="M260 430 Q395 571 560 900 L260 900 Z" fill="#F5A27A" />
        <path d="M360 900 Q581 562 700 380 L700 900 Z" fill="#B3123B" />
        <path d="M700 380 Q853 536 1040 900 L700 900 Z" fill="#F5A27A" />
        <path d="M860 900 Q1068 588 1180 420 L1180 900 Z" fill="#B3123B" />
        <path d="M1180 420 Q1324 564 1500 900 L1180 900 Z" fill="#F5A27A" />

        <path d="M-160 900 Q-4 679 80 560 L80 900 Z" fill="#8E1419" />
        <path d="M80 560 Q188 662 320 900 L80 900 Z" fill="#E86A33" />
        <path d="M260 900 Q429 705 520 600 L520 900 Z" fill="#8E1419" />
        <path d="M520 600 Q637 690 780 900 L520 900 Z" fill="#E86A33" />
        <path d="M700 900 Q882 666 980 540 L980 900 Z" fill="#8E1419" />
        <path d="M980 540 Q1106 648 1260 900 L980 900 Z" fill="#E86A33" />
        <path d="M1160 900 Q1316 692 1400 580 L1400 900 Z" fill="#8E1419" />
        <path d="M1400 580 Q1508 676 1640 900 L1400 900 Z" fill="#E86A33" />

        <path d="M40 900 Q209 783 300 720 L300 900 Z" fill="#5E0609" />
        <path d="M300 720 Q417 774 560 900 L300 900 Z" fill="#C9531F" />
        <path d="M580 900 Q762 796 860 740 L860 900 Z" fill="#5E0609" />
        <path d="M860 740 Q986 788 1140 900 L860 900 Z" fill="#C9531F" />
        <path d="M1040 900 Q1209 770 1300 700 L1300 900 Z" fill="#5E0609" />
        <path d="M1300 700 Q1417 760 1560 900 L1300 900 Z" fill="#C9531F" />
    </svg>
@endif
