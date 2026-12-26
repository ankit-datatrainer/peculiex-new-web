@props(['badge' => null, 'title', 'accent' => null, 'lead' => null, 'image' => null, 'crumbs' => [], 'ticks' => []])
<section {{ $attributes->class(['page-hero', 'on-navy']) }}>
  @if($image)
    <div class="page-hero__media" data-parallax="18"><img src="{{ $image }}" alt="" fetchpriority="high" decoding="async"></div>
  @endif
  <x-circuit />
  <div class="container page-hero__inner">
    @if($crumbs)
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        @foreach($crumbs as [$label, $url])
          <span aria-hidden="true">/</span>
          @if($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif
        @endforeach
      </nav>
    @endif
    @if($badge)<p class="badge" data-hero><i></i>{{ $badge }}</p>@endif
    <h1 class="page-hero__title" data-split="hero">{{ $title }}@if($accent) <span class="accent">{{ $accent }}</span>@endif</h1>
    @if($lead)<p class="page-hero__lead" data-hero>{{ $lead }}</p>@endif
    @if(! $slot->isEmpty())<div class="btn-row" data-hero>{{ $slot }}</div>@endif
    @if($ticks)
      <ul class="ticks" data-hero>
        @foreach($ticks as $tick)<li><x-icon name="circle-check" size="17" />{{ $tick }}</li>@endforeach
      </ul>
    @endif
  </div>
</section>
