@extends('layouts.site')
@section('content')
<x-page-hero title="Cars" accent="Daily" lead="Brand and Packaging" :image="opt('services/seo.webp')" :crumbs="[['Work', route('work')], ['Cars Daily', null]]" :ticks="['2026', 'Transportation', 'Brand and Packaging']" />
<section class="section">
  <div class="container split">
    <figure class="frame" data-frame><div class="frame__img" data-reveal="clip"><img src="{{ opt('services/seo.webp') }}" alt="Cars Daily showcase" data-parallax-img></div></figure>
    <div>
      <x-section-head eyebrow="Cars Daily" title="The" accent="Challenge" />
      <p class="copy" data-reveal>Cars Daily came to us with a vision to redefine the transportation and packaging sector. Our challenge was to craft an identity that captured speed, reliability, and modern logistics, translating it into a seamless digital and physical experience.</p>
      <a href="{{ route('work') }}" class="btn btn--primary" data-reveal data-magnetic>View All Projects <x-icon name="arrow-right" size="18" /></a>
    </div>
  </div>
</section>
<x-process />
<x-cta-band />
@endsection
