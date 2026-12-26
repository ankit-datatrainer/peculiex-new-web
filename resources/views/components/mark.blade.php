@props(['id' => 'm'.\Illuminate\Support\Str::random(5)])
{{-- The Rank Metric Media "R" mark, redrawn as vector in the site palette. --}}
<svg {{ $attributes->merge(['class' => 'mark']) }} viewBox="0 0 800 800" fill="none" aria-hidden="true">
  <defs>
    <linearGradient id="{{ $id }}" x1="180" y1="650" x2="610" y2="170" gradientUnits="userSpaceOnUse">
      <stop offset="0" stop-color="#EA580C"/><stop offset=".5" stop-color="#F97316"/><stop offset="1" stop-color="#FACC15"/>
    </linearGradient>
  </defs>
  <circle cx="400" cy="400" r="400" fill="#0F1B36"/>
  <g transform="translate(40 40) scale(.9)" fill="url(#{{ $id }})">
    <path class="mark__r" d="M192 152H485C568 152 632 226 632 320C632 400 588 460 520 487L642 648H572L505 563V648H445V332H422L475 260L527 332H505V428C545 415 572 372 572 322C572 258 535 212 485 212H250V458L192 550Z"/>
    <path class="mark__b2" d="M365 352H425V648H365Z"/>
    <path class="mark__b1" d="M302 416H345V648H287V550L228 648H158Z"/>
  </g>
</svg>
