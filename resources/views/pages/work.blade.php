@extends('layouts.site')

@section('content')
<x-page-hero class="page-hero--short" badge="Our work & projects" title="Our Client" accent="Work" :image="opt('services/web.webp')"
  lead="Explore our websites, brand identities and campaigns. Filter by service or open a project to see what we delivered for each client.">
</x-page-hero>

<section class="section section--filters">
  <div class="container">
    <div class="filters" role="group" aria-label="Filter projects" data-filters>
      <button type="button" class="is-active" data-f="*" aria-pressed="true">All Projects</button>
      @foreach(\App\Support\SiteContent::projectFilters() as $k => $label)<button type="button" data-f="{{ $k }}" aria-pressed="false">{{ $label }}</button>@endforeach
    </div>
    <p class="sr-only" aria-live="polite" data-filter-status></p>
    <h2 class="sr-only">All client projects</h2>
    <div class="bento" data-filter-grid>
      @foreach($projects as $slug => $project)<x-project-card :slug="$slug" :project="$project" :number="$loop->iteration" />@endforeach
    </div>
  </div>
</section>

<section class="section statement on-navy">
  <x-circuit />
  <div class="container">
    <p class="statement__text" data-scrub-text>These are not just projects, they are stories of our clients, our work, and the impact we made.</p>
    <a href="{{ route('about') }}" class="btn btn--primary" data-magnetic>Learn More About Us <x-icon name="arrow-right" size="18" /></a>
  </div>
</section>
<x-cta-band />
@endsection
