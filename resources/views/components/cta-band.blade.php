@props(['title' => 'Are You Ready to Stand Out?', 'text' => 'Join the forward-thinking brands that trust us to redefine their digital presence.', 'label' => 'Start a Project'])
<section class="section section--tight">
  <div class="container">
    <div class="cta-band on-navy" data-reveal="clip">
      <x-circuit />
      <x-mark class="cta-band__mark" />
      <div>
        <h2 data-split>{{ $title }}</h2>
        <p>{{ $text }}</p>
      </div>
      <a href="{{ route('contact') }}" class="btn btn--primary btn--lg" data-magnetic>{{ $label }} <x-icon name="arrow-right" /></a>
    </div>
  </div>
</section>
