@extends('layouts.site')
@php
  use App\Support\SiteContent;
  $s = SiteContent::services();
  $groups = [
    ['Search & Paid Media', 'Growth', 'Bring in the right customers, then make every campaign pay for itself.', ['seo', 'performance']],
    ['Web & Product', 'Development', 'Fast, modern digital products that are easy to use and ready to grow with you.', ['web', 'app']],
    ['Brand & Creative', 'Identity', 'An identity that feels authentic, stands out naturally and shows up the same way everywhere.', ['branding', 'graphic', 'video']],
    ['Social & Creators', 'Content', 'Meaningful content and trusted voices that keep your audience engaged.', ['social']],
  ];
@endphp

@section('content')
<x-page-hero badge="What we do" title="Digital Marketing" accent="Services" :image="opt('services/performance.webp')"
  lead="High-octane creative energy fused with strategic precision. We deliver end-to-end digital services that ignite brands and accelerate growth."
  :ticks="['Creative intuition', 'Analytical rigor', 'Measurable outcomes']">
  <a href="#catalogue" class="btn btn--primary btn--lg" data-magnetic>Explore Our Services <x-icon name="arrow-right" /></a>
  <a href="{{ route('contact') }}" class="btn btn--light btn--lg" data-magnetic>Talk to Our Team <x-icon name="message-circle" size="18" /></a>
</x-page-hero>

<section class="section" id="catalogue">
  <div class="container">
    @foreach($groups as $g => [$title, $tag, $text, $keys])
      <div class="service-group">
        <div class="service-group__head" data-reveal>
          <b>0{{ $g + 1 }}</b>
          <div><p class="eyebrow eyebrow--plain">{{ $tag }}</p><h2>{{ $title }}</h2><p>{{ $text }}</p></div>
          <span>{{ str_pad(count($keys) + ($g === 3 ? 1 : 0), 2, '0', STR_PAD_LEFT) }} Services</span>
        </div>
        <div class="tile-grid" data-stagger>
          @foreach($keys as $key)
            <article class="tile" id="{{ $key }}" data-tilt>
              <a href="{{ route($s[$key]['route']) }}">
                <div class="tile__media"><img src="{{ opt($s[$key]['image']) }}" alt="" loading="lazy"></div>
                <span class="tile__icon"><x-icon :name="$s[$key]['icon']" size="22" /></span>
                <div class="tile__body">
                  <h3>{{ $s[$key]['title'] }}</h3><p>{{ $s[$key]['desc'] }}</p>
                  <span class="tile__foot">Explore service<x-icon name="arrow-right" size="18" /></span>
                </div>
              </a>
            </article>
          @endforeach
          @if($g === 3)
            <article class="tile" id="influencer" data-tilt>
              <a href="{{ route('influencer') }}">
                <div class="tile__media"><img src="{{ opt('services/influencer.webp') }}" alt="" loading="lazy"></div>
                <span class="tile__icon"><x-icon name="megaphone" size="22" /></span>
                <div class="tile__body">
                  <h3>Influencer Marketing</h3><p>Top digital creators and verified stars represented and curated by Rank Metric Media. Human connection eliminates skepticism before product evaluation.</p>
                  <span class="tile__foot">Explore service<x-icon name="arrow-right" size="18" /></span>
                </div>
              </a>
            </article>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</section>

<section class="section section--soft">
  <div class="container split split--rev">
    <div>
      <x-section-head eyebrow="Our approach" title="How We Drive" accent="Your Growth" />
      <p class="copy" data-reveal>Every service we offer is anchored in a relentless pursuit of measurable outcomes. We combine creative intuition with analytical rigor, building holistic strategies that transform brands from the inside out.</p>
      <a href="{{ route('about') }}" class="btn btn--primary" data-reveal data-magnetic>Explore Methodology <x-icon name="arrow-right" size="18" /></a>
    </div>
    <div class="chart-stack" data-reveal><x-chart :chart="$s['performance']['chart']" /></div>
  </div>
</section>

<x-process />
<x-logo-strip />
<x-cta-band />
@endsection
