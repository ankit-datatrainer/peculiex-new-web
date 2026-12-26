@extends('layouts.site')
@php
  [$h1a, $h1b] = $detail['h1'];
  $others = array_filter($services, fn ($k) => $k !== $key, ARRAY_FILTER_USE_KEY);
@endphp

@section('content')
<x-page-hero :badge="$service['eyebrow']" :title="$h1a" :accent="$h1b" :lead="$service['desc']" :image="opt($service['image'])"
  :crumbs="[['Services', route('services')], [$service['title'], null]]">
  <a href="{{ route('contact') }}" class="btn btn--primary btn--lg" data-magnetic>Start a Project <x-icon name="arrow-right" /></a>
  <a href="#client-work" class="btn btn--glass btn--lg" data-magnetic>See Client Work</a>
</x-page-hero>

<section class="section">
  <div class="container split">
    <figure class="frame" data-frame><div class="frame__img" data-reveal="clip"><img src="{{ opt($service['image']) }}" alt="{{ $service['title'] }} work by Rank Metric Media" data-parallax-img></div></figure>
    <div>
      <x-section-head :eyebrow="$service['tag']" :title="$service['highlights'] ? 'What the work' : 'How we'" :accent="$service['highlights'] ? 'delivered' : 'work'" />
      <ol class="number-cards" data-stagger>
        @if($service['highlights'])
          @foreach($service['highlights'] as $i => $h)<li><b>0{{ $i + 1 }}</b><p>{{ $h }}</p></li>@endforeach
        @else
          @foreach(\App\Support\SiteContent::process() as $i => $p)<li><b>0{{ $i + 1 }}</b><p><strong>{{ $p['title'] }}.</strong> {{ $p['text'] }}</p></li>@endforeach
        @endif
      </ol>
      <a href="{{ route('contact') }}" class="btn btn--primary" data-reveal data-magnetic>Get in Touch</a>
    </div>
  </div>
</section>

<section class="section section--soft" id="included">
  <div class="container">
    <x-section-head eyebrow="What you get" :title="$detail['label']" accent="services we offer" align="center" />
    <div class="pillars" data-stagger>
      @foreach($detail['includes'] as [$name, $text])<div class="pillar"><span class="chip-icon"><x-icon name="check" size="24" /></span><h3>{{ $name }}</h3><p>{{ $text }}</p></div>@endforeach
    </div>
  </div>
</section>

@if($service['chart'])
<section class="section section--soft section--chart">
  <div class="container"><div class="chart-stack" data-reveal><x-chart :chart="$service['chart']" /></div></div>
</section>
@endif

<section class="section" id="client-work">
  <div class="container">
    <x-section-head eyebrow="Client work" title="Projects behind" :accent="$service['title']" align="center" />
    <div class="post-grid post-grid--projects" data-stagger>
      @foreach($related as $slug => $project)<x-project-card :slug="$slug" :project="$project" :number="$loop->iteration" />@endforeach
    </div>
  </div>
</section>

<section class="section section--soft" id="faq">
  <div class="container faq">
    <x-section-head eyebrow="Common questions" :title="$detail['label']" accent="FAQs" lead="Straight answers to what clients ask before they start." />
    <div class="accordion" data-stagger>
      @foreach($detail['faqs'] as [$q, $a])
        <details name="faq" @if($loop->first) open @endif><summary>{{ $q }}<span><x-icon name="plus" size="18" /></span></summary><div><p>{{ $a }}</p></div></details>
      @endforeach
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <x-section-head eyebrow="Keep exploring" title="More of what" accent="we do" />
    <div class="chips-grid" data-stagger>
      @foreach($others as $o)<a href="{{ route($o['route']) }}"><span class="chip-icon"><x-icon :name="$o['icon']" size="22" /></span>{{ $o['title'] }}<x-icon name="arrow-up-right" size="18" class="icon chips-grid__go" /></a>@endforeach
    </div>
  </div>
</section>
<x-cta-band />
@endsection
