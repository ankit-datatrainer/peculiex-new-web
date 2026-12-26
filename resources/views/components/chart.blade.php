@props(['chart'])
@php
    $v = $chart['values']; $n = count($v); $max = max($v) * 1.12; $w = 640; $h = 300; $b = 46; $t = 34; $l = 18; $r = 18;
    $iw = $w - $l - $r; $ih = $h - $b - $t;
    $fmt = fn ($x) => $x >= 1000 ? number_format($x) : rtrim(rtrim(number_format($x, 1), '0'), '.');
    $y = fn ($x) => round($t + $ih - $x / $max * $ih, 1);
    $x = fn ($i) => $chart['type'] === 'bar' ? round($l + ($i + .5) * $iw / $n, 1) : round($l + 22 + $i * ($iw - 44) / ($n - 1), 1);
    $summary = collect($v)->map(fn ($val, $i) => $chart['labels'][$i].': '.$fmt($val).$chart['unit'])->implode(', ');
@endphp
<figure class="chart" data-chart-type="{{ $chart['type'] }}">
  <figcaption>{{ $chart['title'] }}</figcaption>
  <svg viewBox="0 0 {{ $w }} {{ $h }}" role="img" aria-label="{{ $chart['title'] }}. {{ $summary }}">
    @foreach([0, .33, .66] as $g)<line x1="{{ $l }}" x2="{{ $w - $r }}" y1="{{ round($t + $ih * $g) }}" y2="{{ round($t + $ih * $g) }}" class="chart__grid"/>@endforeach
    <line x1="{{ $l }}" x2="{{ $w - $r }}" y1="{{ $t + $ih }}" y2="{{ $t + $ih }}" class="chart__axis"/>
    @if($chart['type'] === 'bar')
      @foreach($v as $i => $val)
        <rect class="chart__bar" x="{{ $x($i) - 34 }}" width="68" y="{{ $y($val) }}" height="{{ round($t + $ih - $y($val), 1) }}" rx="6"/>
      @endforeach
    @else
      <path class="chart__line" pathLength="1" d="@foreach($v as $i => $val){{ $i ? 'L' : 'M' }}{{ $x($i) }} {{ $y($val) }} @endforeach"/>
      @foreach($v as $i => $val)<circle class="chart__dot" cx="{{ $x($i) }}" cy="{{ $y($val) }}" r="5.5"/>@endforeach
    @endif
    @foreach($v as $i => $val)
      <text x="{{ $x($i) }}" y="{{ $y($val) - 14 }}" text-anchor="middle" class="chart__value">{{ $fmt($val) }}{{ $chart['unit'] }}</text>
      <text x="{{ $x($i) }}" y="{{ $h - 16 }}" text-anchor="middle" class="chart__label">{{ $chart['labels'][$i] }}</text>
    @endforeach
  </svg>
</figure>
