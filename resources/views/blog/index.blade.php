@extends('layouts.site')
@php $feature = ($posts->currentPage() === 1 && ! $search && $posts->count() > 0) ? $posts->first() : null; @endphp
@section('content')
<x-page-hero class="page-hero--short" :badge="setting('site_name', 'Rank Metric Media').' Insights'" :title="$heading" :lead="$lead" :image="opt('services/branding.webp')" />

<section class="section section--blog">
  <div class="container">
    <form action="{{ route('blog.index') }}" method="GET" class="search-pill" role="search">
      <label class="sr-only" for="blog-q">Search articles</label>
      <input id="blog-q" type="search" name="q" value="{{ $search }}" placeholder="Search articles…">
      <button class="btn btn--primary btn--pill"><x-icon name="search" size="17" />Search</button>
    </form>
    <div class="filters filters--links">
      <a href="{{ route('blog.index') }}" @class(['is-active' => ! $activeCategory && ! $search])>All stories</a>
      @foreach($categories as $category)
        <a href="{{ route('blog.category', $category->slug) }}" @class(['is-active' => $activeCategory?->id === $category->id])>{{ $category->name }} <small>{{ $category->posts_count }}</small></a>
      @endforeach
    </div>

    @if($posts->isEmpty())
      <div class="empty"><x-icon name="search" size="34" /><h2>Nothing here yet</h2>
        @if($search)<p>No articles match “{{ $search }}”. Try a different search.</p><a href="{{ route('blog.index') }}" class="btn btn--primary">Clear search</a>
        @else<p>New articles are on the way — check back shortly.</p>@endif
      </div>
    @else
      @if($feature)
        <article class="feature-post" data-reveal>
          <a href="{{ route('blog.show', $feature->slug) }}" class="feature-post__media" tabindex="-1" aria-hidden="true" data-cursor="Read"><img src="{{ $feature->display_image_url }}" alt="{{ $feature->featured_image_alt ?: $feature->title }}"></a>
          <div>
            <p class="post-card__meta">@if($feature->category)<a href="{{ route('blog.category', $feature->category->slug) }}">{{ $feature->category->name }}</a>@endif<span><x-icon name="calendar" size="15" />{{ $feature->published_label }}</span><span><x-icon name="user" size="15" />{{ $feature->author?->name ?? setting('site_name') }}</span></p>
            <h2><a href="{{ route('blog.show', $feature->slug) }}">{{ $feature->title }}</a></h2>
            <p>{{ $feature->excerpt }}</p>
            <a href="{{ route('blog.show', $feature->slug) }}" class="link-arrow">Read full article <x-icon name="arrow-right" size="17" /></a>
          </div>
        </article>
      @endif
      <div class="post-grid" data-stagger>
        @foreach($posts as $i => $post)@continue($feature && $post->is($feature))<x-post-card :post="$post" :index="$i" />@endforeach
      </div>
      @if($posts->hasPages())<nav class="pagination" aria-label="Blog pagination">{{ $posts->links('vendor.pagination.rmm') }}</nav>@endif
    @endif
    <x-newsletter />
  </div>
</section>
@endsection
