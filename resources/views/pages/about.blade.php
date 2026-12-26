@extends('layouts.site')
@php use App\Support\SiteContent; @endphp
@section('content')
<x-page-hero badge="About Rank Metric Media" title="It's a Voice, a Vibe," accent="a Vision." :image="opt('services/video.webp')"
  lead="We exist at the intersection of high-end editorial aesthetics and functional rawness — crafting digital experiences that don't just perform, they resonate."
  :ticks="['Design', 'Strategy', 'Storytelling', 'Growth']">
  <a href="{{ route('contact') }}" class="btn btn--primary btn--lg" data-magnetic>Start a Project <x-icon name="arrow-right" /></a>
  <a href="{{ route('services') }}" class="btn btn--glass btn--lg" data-magnetic>Explore Our Services</a>
</x-page-hero>

<section class="section">
  <div class="container split">
    <div class="duo">
      <figure data-reveal="clip"><img src="{{ opt('services/graphic.webp') }}" alt="Brand identity system laid out as posters and collateral" loading="lazy" data-parallax-img></figure>
      <figure data-reveal="clip"><img src="{{ opt('services/video.webp') }}" alt="Editor grading footage in a studio" loading="lazy" data-parallax-img></figure>
      <p class="duo__tag"><x-icon name="zap" size="18" />Built with Passion</p>
    </div>
    <div>
      <x-section-head eyebrow="Our philosophy" title="We don't follow trends." accent="We set the standard." />
      <p class="copy" data-reveal>Every project begins with a single question: <em>what would make this unforgettable?</em> We combine strategic rigor with creative audacity to deliver work that elevates brands beyond category norms.</p>
      <a href="{{ route('work') }}" class="btn btn--primary" data-reveal data-magnetic>See Our Work <x-icon name="arrow-right" size="18" /></a>
    </div>
  </div>
</section>

<section class="section section--soft">
  <div class="container">
    <x-section-head eyebrow="By the numbers" title="A track record built on outcomes," accent="not promises." align="center" />
    <div class="peach-panel record" data-stagger>
      @foreach(SiteContent::trackRecord() as $r)
        <div class="record__card" data-stat>
          <span class="chip-icon"><x-icon :name="$r['icon']" size="24" /></span>
          <p class="record__num"><span data-count="{{ $r['value'] }}">{{ $r['value'] }}</span>{{ $r['suffix'] }}</p>
          <h3>{{ $r['title'] }}</h3><p>{{ $r['text'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section statement on-navy">
  <x-circuit />
  <div class="container">
    <x-icon name="quote" size="54" class="icon statement__q" />
    <blockquote class="statement__text" data-scrub-text>People do not buy goods and services. They buy relations, stories, and magic.</blockquote>
    <p class="statement__by">Seth Godin</p>
  </div>
</section>

<x-process title="The Prismatic" accent="Process" lead="How every engagement moves from first question to finished work." />
<x-testimonials />
<x-cta-band title="Ready to stand out?" text="Let's build something unforgettable together." />
@endsection
