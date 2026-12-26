@props(['slug', 'project', 'number' => 1, 'wide' => false])
<article {{ $attributes->class(['project-card', 'project-card--wide' => $wide]) }} data-filter="{{ implode(' ', $project['filter']) }}">
  <a href="{{ route('work.show', $slug) }}" class="project-card__link" data-cursor="View">
    <div class="project-card__media @unless($project['image']) project-card__media--logo @endunless">
      @if($project['image'])
        <img class="project-card__sq" src="{{ opt($project['square']) }}" alt="" loading="lazy" decoding="async">
        <img src="{{ opt($project['image']) }}" alt="{{ $project['name'] }} project by Rank Metric Media" loading="lazy" decoding="async" width="1400" height="788">
      @else
        <img src="{{ opt($project['logo']) }}" alt="{{ $project['name'] }} logo" {!! img_dims('assets/opt/'.$project['logo']) !!} loading="lazy" decoding="async">
      @endif
    </div>
    <div class="project-card__body">
      <p class="project-card__meta"><span>{{ $project['category'] }}</span><b>{{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</b></p>
      <h3>{{ $project['name'] }}</h3>
      <p class="project-card__text">{{ $project['desc'] }}</p>
      <span class="link-arrow">View project <x-icon name="arrow-right" size="17" /></span>
    </div>
  </a>
</article>
