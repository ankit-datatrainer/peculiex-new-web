@props(['service', 'key'])
<article class="service-card" id="{{ $key }}" data-tilt>
  <a href="{{ route($service['route']) }}">
    <div class="service-card__body">
      <span class="chip-icon"><x-icon :name="$service['icon']" size="24" /></span>
      <h3>{{ $service['title'] }}</h3>
      <p>{{ $service['desc'] }}</p>
      <span class="link-arrow">Explore service <x-icon name="arrow-up-right" size="17" /></span>
    </div>
    <div class="service-card__media"><img src="{{ opt($service['image']) }}" alt="" loading="lazy" decoding="async"></div>
  </a>
</article>
