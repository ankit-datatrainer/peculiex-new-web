@extends('layouts.site')
@php
  use App\Support\SiteContent;
  $talent = SiteContent::talent();
  $faces = [...array_slice($talent['celebrities'], 0, 6), ...array_slice($talent['influencers'], 0, 6)];
@endphp

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero on-navy" id="hero">
  <div class="hero__scene" id="hero-scene" data-src="{{ asset('assets/opt/hero-poster.webp') }}">
    <img src="{{ asset('assets/opt/hero-poster.webp') }}" alt="" fetchpriority="high" decoding="async" width="1400" height="1000">
  </div>
  <x-circuit />
  <div class="container hero__inner">
    <div class="hero__copy">
      <p class="badge" data-hero><i></i>Digital Marketing Agency in Delhi</p>
      <h1 class="hero__title" data-split="hero">Your Business Doesn't Have a Marketing Problem. <span class="accent">It Has a Trust Problem.</span></h1>
      <p class="hero__lead" data-hero>{{ setting('footer_blurb', 'We help brands stand out through powerful design, strategy and storytelling.') }}</p>
      <div class="btn-row" data-hero>
        <a href="{{ route('contact') }}" class="btn btn--primary btn--lg" data-magnetic>Build My Growth System <x-icon name="arrow-right" /></a>
        <a href="{{ route('services') }}" class="btn btn--glass btn--lg" data-magnetic>Explore Our Services</a>
      </div>
      <ul class="ticks ticks--gold" data-hero>
        <li><x-icon name="chart-line" size="19" />Performance Marketing</li>
        <li><x-icon name="target" size="19" />SEO & Organic Growth</li>
      </ul>
    </div>
  </div>
</section>

{{-- ===== DOUBLE TICKER ===== --}}
<div class="tickers">
  <x-marquee tone="amber" direction="left" :items="[['search','SEO'],['chart-line','Performance Marketing'],['code-xml','Web Development'],['gem','Branding'],['smartphone','App Development']]" />
  <x-marquee tone="deep" direction="right" :items="[['megaphone','Influencer Marketing'],['clapperboard','Video Editing'],['pen-tool','Graphic Design'],['share-2','Social Media Management'],['trending-up','Organic Growth']]" />
</div>

{{-- ===== WHO WE ARE ===== --}}
<section class="section section--soft" id="about-manifesto">
  <div class="container split">
    <figure class="frame" data-frame>
      <div class="frame__img" data-reveal="clip"><img src="{{ opt('services/performance.webp') }}" alt="Growth dashboards open on a laptop in the Rank Metric Media studio" loading="lazy" data-parallax-img></div>
    </figure>
    <div>
      <x-section-head eyebrow="Who we are" title="It's a Voice, a Vibe," accent="a Vision." />
      <p class="copy" data-reveal>We exist at the intersection of high-end editorial aesthetics and functional rawness — crafting digital experiences that don't just perform, they resonate.</p>
      <p class="copy" data-reveal>Every project begins with a single question: what would make this unforgettable? We combine strategic rigor with creative audacity to deliver work that elevates brands beyond category norms.</p>
      <a href="{{ route('about') }}" class="btn btn--primary" data-reveal data-magnetic>Learn More</a>
    </div>
  </div>
</section>

{{-- ===== NUMBERS ===== --}}
<section class="stats on-navy" id="stats">
  <x-circuit />
  <div class="container">
    <h2 class="section-title section-title--sm" data-split>Our Impact <span class="accent">in Numbers</span></h2>
    <dl class="stats__grid">
      @foreach(SiteContent::impactStats() as $stat)
        <div class="stat" data-stat>
          <x-icon :name="$stat['icon']" size="26" />
          <dd><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><em>{{ $stat['suffix'] }}</em></dd>
          <dt>{{ $stat['label'] }}</dt>
          <i></i>
        </div>
      @endforeach
    </dl>
  </div>
</section>

{{-- ===== FEATURED WORK: pinned horizontal gallery ===== --}}
<section class="section featured" id="work">
  <div class="container featured__head">
    <x-section-head eyebrow="Our portfolio" title="Selected" accent="Works" lead="A curated collection of our most impactful digital transformations." />
    <a href="{{ route('work') }}" class="btn btn--outline" data-magnetic>View All Projects <x-icon name="arrow-right" size="18" /></a>
  </div>
  <div class="hgallery" data-hgallery>
    <div class="hgallery__track">
      @foreach(SiteContent::featuredProjects() as $slug => $project)
        <x-project-card :slug="$slug" :project="$project" :number="$loop->iteration" />
      @endforeach
    </div>
  </div>
  <div class="container"><div class="hgallery__bar" aria-hidden="true"><i></i></div></div>
</section>

{{-- ===== SERVICES ===== --}}
<section class="section section--soft" id="services">
  <div class="container">
    <x-section-head eyebrow="What we do" title="Our" accent="Capabilities" align="center" lead="High-octane creative energy fused with strategic precision. We deliver end-to-end digital services that ignite brands and accelerate growth." />
    <div class="peach-panel">
      <div class="service-grid" data-stagger>
        @foreach(SiteContent::coreServices() as $key => $service)<x-service-card :service="$service" :key="$key" />@endforeach
      </div>
    </div>
    <div class="talk-bar on-navy" data-reveal>
      <div><h3>Have an ambitious vision?</h3><p>Partner with us to scale your brand and digital presence.</p></div>
      <a href="{{ route('contact') }}" class="btn btn--primary" data-magnetic>Get in Touch <x-icon name="arrow-right" size="18" /></a>
    </div>
  </div>
</section>

<x-process />

{{-- ===== CREATORS ===== --}}
<section class="section creators on-navy">
  <x-circuit />
  <div class="container creators__head">
    <x-section-head eyebrow="Influencer & Creator" title="Faces You Know, Reach" accent="You Can Book" lead="Top digital creators and verified stars represented and curated by Rank Metric Media." />
    <a href="{{ route('influencer') }}" class="btn btn--primary" data-magnetic>Explore the Roster <x-icon name="arrow-right" size="18" /></a>
  </div>
  <div class="faces" data-marquee="left">
    <div class="marquee__track">
      @for($i = 0; $i < 2; $i++)
        <ul @if($i) aria-hidden="true" @endif>
          @foreach($faces as [$name, $handle, $role, $img])
            <li><img src="{{ opt('talent/'.$img.'.webp') }}" alt="{{ $i ? '' : $name }}" loading="lazy" width="230" height="280"><b>{{ $name }}</b><span>{{ $role }}</span></li>
          @endforeach
        </ul>
      @endfor
    </div>
  </div>
</section>

<x-testimonials />
<x-logo-strip />

{{-- ===== FAQ ===== --}}
<section class="section" id="faq">
  <div class="container faq">
    <x-section-head eyebrow="Common questions" title="Frequently Asked" accent="Questions" lead="Find answers to common questions about how we work, what we do and how to get started." />
    <div class="accordion" data-stagger>
      @foreach(SiteContent::faqs() as $i => $faq)
        <details name="faq" @if(! $i) open @endif><summary>{{ $faq['q'] }}<span><x-icon name="plus" size="18" /></span></summary><div><p>{{ $faq['a'] }}</p></div></details>
      @endforeach
    </div>
  </div>
</section>

{{-- ===== JOURNAL ===== --}}
@if($latestPosts->isNotEmpty())
<section class="section section--soft" id="journal">
  <div class="container">
    <div class="featured__head">
      <x-section-head eyebrow="From the journal" :title="setting('home_blog_heading', 'Ideas that move metrics')" :lead="setting('home_blog_sub', 'Strategy, creative and performance thinking from the team building growth systems every day.')" />
      <a href="{{ route('blog.index') }}" class="btn btn--outline" data-magnetic>Read the Blog <x-icon name="arrow-right" size="18" /></a>
    </div>
    <div class="post-grid" data-stagger>
      @foreach($latestPosts as $i => $post)<x-post-card :post="$post" :index="$i + 1" />@endforeach
    </div>
  </div>
</section>
@endif

<x-cta-band />
@endsection
