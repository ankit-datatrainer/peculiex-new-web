@extends('layouts.site')

@section('content')
<x-page-hero class="page-hero--short page-hero--project" :title="$project['name']" :lead="$project['desc']" :image="$project['image'] ? opt($project['image']) : null"
  :crumbs="[['Work', route('work')], [$project['name'], null]]" :ticks="[$project['category'], $project['sector']]" />

<section class="section project">
  <div class="container">
    @if($project['image'])
      <figure class="project__cover" data-reveal="clip"><img src="{{ opt($project['image']) }}" alt="{{ $project['name'] }} creative by Rank Metric Media" width="1400" height="788"></figure>
    @endif

    @if(filled($project['url'] ?? null))
      <p class="project__visit" data-reveal>
        <a href="{{ $project['url'] }}" class="btn btn--primary" target="_blank" rel="noopener noreferrer">Visit {{ $project['name'] }} <x-icon name="arrow-up-right" size="18" /></a>
      </p>
    @endif

    @if($project['stats'])
      <dl class="project__stats" data-stagger>
        @foreach($project['stats'] as [$value, $label])<div><dd>{{ $value }}</dd><dt>{{ $label }}</dt></div>@endforeach
        <div class="project__logo"><img src="{{ opt($project['logo']) }}" alt="{{ $project['name'] }} logo" {!! img_dims('assets/opt/'.$project['logo']) !!}></div>
      </dl>
    @else
      <div class="project__logo project__logo--solo" data-reveal><img src="{{ opt($project['logo']) }}" alt="{{ $project['name'] }} logo" {!! img_dims('assets/opt/'.$project['logo']) !!}></div>
    @endif

    <div class="project__cols">
      <div>
        <h2 class="section-title section-title--sm" data-split>Services <span class="accent">delivered</span></h2>
        <ul class="checks" data-stagger>@foreach($project['services'] as $item)<li><x-icon name="check" size="16" />{{ $item }}</li>@endforeach</ul>
      </div>
      <div>
        <h2 class="section-title section-title--sm" data-split>Key <span class="accent">impact</span></h2>
        <ol class="impact" data-stagger>@foreach($project['impact'] as $item)<li>{{ $item }}</li>@endforeach</ol>
      </div>
    </div>

    @if($project['pillars'])
      <div class="pillars" data-stagger>
        @foreach($project['pillars'] as [$icon, $title, $text])<div class="pillar"><span class="chip-icon"><x-icon :name="$icon" size="24" /></span><h3>{{ $title }}</h3><p>{{ $text }}</p></div>@endforeach
      </div>
    @endif

    @if($relatedServices)
      <div class="project__links" data-reveal>
        <h2 class="section-title section-title--sm">Services <span class="accent">behind this project</span></h2>
        <div class="chips-grid">@foreach($relatedServices as $s)<a href="{{ route($s['route']) }}"><span class="chip-icon"><x-icon :name="$s['icon']" size="22" /></span>{{ $s['title'] }}<x-icon name="arrow-up-right" size="18" class="icon chips-grid__go" /></a>@endforeach</div>
      </div>
    @endif

    @if($project['gallery'])
      <div class="project__gallery project__gallery--{{ count($project['gallery']) }}">
        @foreach($project['gallery'] as $img)<figure data-reveal="clip"><img src="{{ opt($img) }}" alt="{{ $project['name'] }} {{ strtolower($project['category']) }} design sample {{ $loop->iteration }} by Rank Metric Media" {!! img_dims('assets/opt/'.$img) !!} loading="lazy"></figure>@endforeach
      </div>
    @endif
  </div>
</section>

<a href="{{ route('work.show', $nextSlug) }}" class="next-project on-navy" data-cursor="Next">
  <x-circuit />
  <span class="container"><small>Next project</small><strong>{{ $next['name'] }} <x-icon name="arrow-right" size="54" stroke="1.6" /></strong></span>
</a>
@endsection
