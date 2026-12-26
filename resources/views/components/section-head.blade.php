@props(['eyebrow' => null, 'title', 'accent' => null, 'lead' => null, 'align' => 'left', 'as' => 'h2'])
<div {{ $attributes->class(['section-head', 'section-head--center' => $align === 'center']) }}>
  @if($eyebrow)<p class="eyebrow" data-reveal="fade">{{ $eyebrow }}</p>@endif
  <{{ $as }} class="section-title" data-split>{{ $title }}@if($accent) <span class="accent">{{ $accent }}</span>@endif</{{ $as }}>
  @if($lead)<p class="section-lead" data-reveal>{{ $lead }}</p>@endif
  {{ $slot }}
</div>
