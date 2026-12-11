@props([
    'mood' => 'sob',
    'code' => null,
    'label' => null,
])

{{--
    One character, many moods. The body, legs, hair and hoodie are the design's
    404 drawing unchanged — only the arms, face and props swap per mood, so
    every page is recognisably the same person having a different bad day.

    Colours are literal rather than tokens: this is a drawing with its own
    internal contrast (dark outlines on warm skin), not a surface that should
    invert with the theme.
--}}
<svg
    viewBox="0 0 320 376"
    role="img"
    aria-label="{{ $label ?? __('A developer reacting to the error') }}"
    {{ $attributes->class(['h-auto w-[340px] max-w-[84vw] shrink-0 overflow-visible']) }}
>
    <ellipse class="mascot-shadow" cx="160" cy="342" rx="96" ry="9" fill="#E4D6C8" />

    {{-- The code, propped on the ground like a little sign --}}
    @if ($code)
        <g aria-hidden="true">
            <rect x="232" y="282" width="64" height="42" rx="5" fill="#7A0B10" stroke="#2A0A0B" stroke-width="4" transform="rotate(-8 264 303)" />
            <text x="264" y="310" text-anchor="middle" font-family="Anton, Impact, sans-serif" font-size="18" fill="#FFF7F0" transform="rotate(-8 264 303)">{{ $code }}</text>
            <rect x="224" y="324" width="80" height="9" rx="4" fill="#E4D6C8" stroke="#2A0A0B" stroke-width="4" />
        </g>
    @endif

    <g class="{{ $mood === 'sob' ? 'mascot-bob' : ($mood === 'dizzy' ? 'mascot-sway' : '') }}">
        {{-- Legs and shoes --}}
        <path d="M112 298 H150 V326 H112 Z M170 298 H208 V326 H170 Z" fill="#7A0B10" stroke="#2A0A0B" stroke-width="4" stroke-linejoin="round" />
        <ellipse cx="128" cy="332" rx="24" ry="10" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="4" />
        <ellipse cx="192" cy="332" rx="24" ry="10" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="4" />

        {{-- Arms --}}
        @switch($mood)
            @case('sob')
                <g class="mascot-arm-l">
                    <path d="M104 214 Q66 200 56 162" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                    <path d="M104 214 Q66 200 56 162" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                    <circle cx="54" cy="152" r="14" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                </g>
                <g class="mascot-arm-r">
                    <path d="M216 214 Q254 200 264 162" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                    <path d="M216 214 Q254 200 264 162" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                    <circle cx="266" cy="152" r="14" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                </g>
                @break

            @case('shrug')
                {{-- Palms up, elbows in: the universal "no idea" --}}
                <path d="M104 220 Q70 222 60 190" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M104 220 Q70 222 60 190" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <circle cx="58" cy="180" r="14" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                <path d="M216 220 Q250 222 260 190" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M216 220 Q250 222 260 190" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <circle cx="262" cy="180" r="14" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                @break

            @case('block')
                {{-- Arms crossed over the chest --}}
                <path d="M106 226 L214 254" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M106 226 L214 254" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <path d="M214 226 L106 254" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M214 226 L106 254" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <circle cx="104" cy="254" r="13" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                <circle cx="216" cy="254" r="13" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                @break

            @case('panic')
                {{-- Both hands clamped to the head --}}
                <path d="M106 220 Q84 170 96 140" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M106 220 Q84 170 96 140" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <path d="M214 220 Q236 170 224 140" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M214 220 Q236 170 224 140" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                @break

            @default
                {{-- Resting at the sides --}}
                <path d="M104 218 Q84 250 88 282" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M104 218 Q84 250 88 282" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <circle cx="88" cy="290" r="14" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
                <path d="M216 218 Q236 250 232 282" fill="none" stroke="#2A0A0B" stroke-width="28" stroke-linecap="round" />
                <path d="M216 218 Q236 250 232 282" fill="none" stroke="#E86A33" stroke-width="20" stroke-linecap="round" />
                <circle cx="232" cy="290" r="14" fill="#A8643E" stroke="#2A0A0B" stroke-width="4" />
        @endswitch

        {{-- Hoodie --}}
        <path d="M100 200 Q160 186 220 200 L236 290 Q236 300 226 300 H94 Q84 300 84 290 Z" fill="#E86A33" stroke="#2A0A0B" stroke-width="5" stroke-linejoin="round" />
        <path d="M122 262 H198 L194 288 H126 Z" fill="#C9531F" stroke="#2A0A0B" stroke-width="4" stroke-linejoin="round" />
        <path d="M146 212 V238 M174 212 V238" stroke="#FFF7F0" stroke-width="4" stroke-linecap="round" />

        {{-- Head --}}
        <circle cx="74" cy="140" r="15" fill="#A8643E" stroke="#2A0A0B" stroke-width="5" />
        <circle cx="246" cy="140" r="15" fill="#A8643E" stroke="#2A0A0B" stroke-width="5" />
        <circle cx="160" cy="130" r="88" fill="#A8643E" stroke="#2A0A0B" stroke-width="5" />
        <path d="M74 122 L62 72 L94 50 L100 30 L130 40 L150 12 L168 40 L198 22 L206 52 L244 60 L246 122 Q210 88 160 92 Q110 88 74 122 Z" fill="#7A0B10" stroke="#2A0A0B" stroke-width="5" stroke-linejoin="round" />

        {{-- Brows --}}
        @if ($mood === 'block')
            <path d="M102 104 L132 116 M218 104 L188 116" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" />
        @elseif ($mood === 'shrug')
            <path d="M100 112 L132 102 M220 102 L188 112" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" />
        @elseif ($mood !== 'sleep')
            <path d="M100 110 L132 99 M220 110 L188 99" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" />
        @endif

        {{-- Eyes --}}
        @switch($mood)
            @case('sob')
                <path d="M104 122 L128 132 L104 142 M216 122 L192 132 L216 142" fill="none" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
                @break

            @case('sleep')
                <path d="M104 132 Q120 146 136 132 M184 132 Q200 146 216 132" fill="none" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" />
                @break

            @case('dizzy')
                <g class="mascot-spin">
                    <path d="M120 134 m-14 0 a14 14 0 1 1 14 14 a9 9 0 1 1 -9 -9" fill="none" stroke="#2A0A0B" stroke-width="5" stroke-linecap="round" />
                </g>
                <g class="mascot-spin">
                    <path d="M200 134 m-14 0 a14 14 0 1 1 14 14 a9 9 0 1 1 -9 -9" fill="none" stroke="#2A0A0B" stroke-width="5" stroke-linecap="round" />
                </g>
                @break

            @case('panic')
                <circle cx="120" cy="134" r="16" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="5" />
                <circle cx="200" cy="134" r="16" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="5" />
                <circle cx="120" cy="136" r="5" fill="#2A0A0B" />
                <circle cx="200" cy="136" r="5" fill="#2A0A0B" />
                @break

            @default
                <circle cx="120" cy="134" r="11" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="5" />
                <circle cx="200" cy="134" r="11" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="5" />
                <circle cx="122" cy="136" r="5" fill="#2A0A0B" />
                <circle cx="202" cy="136" r="5" fill="#2A0A0B" />
        @endswitch

        <ellipse cx="102" cy="162" rx="14" ry="8" fill="#B3123B" opacity=".45" />
        <ellipse cx="218" cy="162" rx="14" ry="8" fill="#B3123B" opacity=".45" />
        <path d="M155 146 Q160 150 165 146" fill="none" stroke="#2A0A0B" stroke-width="4" stroke-linecap="round" />

        {{-- Mouth --}}
        @switch($mood)
            @case('sob')
                <g class="mascot-wail">
                    <path d="M126 158 Q160 150 194 158 Q200 202 160 210 Q120 202 126 158 Z" fill="#2A0A0B" />
                    <path d="M136 161 Q160 156 184 161 L182 170 Q160 166 138 170 Z" fill="#FFF7F0" />
                    <path d="M140 197 Q160 183 180 197 Q172 208 160 209 Q148 208 140 197 Z" fill="#E86A33" />
                </g>
                @break

            @case('panic')
                <ellipse cx="160" cy="180" rx="22" ry="26" fill="#2A0A0B" />
                <path d="M142 170 Q160 165 178 170 L176 178 Q160 174 144 178 Z" fill="#FFF7F0" />
                @break

            @case('sleep')
                <ellipse cx="160" cy="180" rx="13" ry="16" fill="#2A0A0B" />
                @break

            @case('block')
                <path d="M134 184 Q160 172 186 184" fill="none" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" />
                @break

            @default
                <path d="M136 180 H184" stroke="#2A0A0B" stroke-width="6" stroke-linecap="round" />
        @endswitch

        {{-- Per-mood extras --}}
        @if ($mood === 'sob')
            <path d="M102 134 Q62 128 40 206" fill="none" stroke="#F5A27A" stroke-width="14" stroke-linecap="round" />
            <path d="M218 134 Q258 128 280 206" fill="none" stroke="#F5A27A" stroke-width="14" stroke-linecap="round" />
            <path class="mascot-flow" d="M102 134 Q62 128 40 206" fill="none" stroke="#FFF7F0" stroke-width="4" stroke-linecap="round" />
            <path class="mascot-flow" d="M218 134 Q258 128 280 206" fill="none" stroke="#FFF7F0" stroke-width="4" stroke-linecap="round" />
            <circle class="mascot-drop" style="--dx:-10px" cx="40" cy="210" r="5" fill="#F5A27A" />
            <circle class="mascot-drop d2" style="--dx:-18px" cx="38" cy="208" r="4" fill="#F5A27A" />
            <circle class="mascot-drop d3" style="--dx:-4px" cx="42" cy="210" r="4" fill="#F5A27A" />
            <circle class="mascot-drop" style="--dx:10px" cx="280" cy="210" r="5" fill="#F5A27A" />
            <circle class="mascot-drop d2" style="--dx:18px" cx="282" cy="208" r="4" fill="#F5A27A" />
            <circle class="mascot-drop d3" style="--dx:4px" cx="278" cy="210" r="4" fill="#F5A27A" />
        @elseif ($mood === 'sleep')
            <text class="mascot-snore" x="232" y="76" font-family="Anton, Impact, sans-serif" font-size="26" fill="#7A0B10">z</text>
            <text class="mascot-snore z2" x="244" y="58" font-family="Anton, Impact, sans-serif" font-size="20" fill="#7A0B10">z</text>
            <text class="mascot-snore z3" x="254" y="42" font-family="Anton, Impact, sans-serif" font-size="15" fill="#7A0B10">z</text>
        @elseif ($mood === 'panic')
            <path class="mascot-spark" d="M160 6 L168 24 L152 24 Z" fill="#E86A33" stroke="#2A0A0B" stroke-width="3" stroke-linejoin="round" />
            <path class="mascot-spark s2" d="M104 20 L116 34 L100 38 Z" fill="#E86A33" stroke="#2A0A0B" stroke-width="3" stroke-linejoin="round" />
            <path class="mascot-spark s3" d="M216 20 L204 34 L220 38 Z" fill="#E86A33" stroke="#2A0A0B" stroke-width="3" stroke-linejoin="round" />
        @elseif ($mood === 'wait')
            {{-- A clock, because waiting is the whole message --}}
            <circle cx="262" cy="210" r="30" fill="#FFF7F0" stroke="#2A0A0B" stroke-width="5" />
            <g class="mascot-tick">
                <path d="M262 210 V190" stroke="#2A0A0B" stroke-width="5" stroke-linecap="round" />
            </g>
            <path d="M262 210 L276 218" stroke="#2A0A0B" stroke-width="5" stroke-linecap="round" />
            <circle cx="262" cy="210" r="4" fill="#2A0A0B" />
        @endif
    </g>
</svg>
