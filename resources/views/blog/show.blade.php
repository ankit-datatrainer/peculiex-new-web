@extends('layouts.site')
@php $url = urlencode(route('blog.show', $post->slug)); $text = urlencode($post->title); $author = $post->author?->name ?? setting('site_name', 'Rank Metric Media'); @endphp
@section('content')
<div class="read-progress" aria-hidden="true"></div>
<x-page-hero class="page-hero--article" :badge="$post->category?->name ?? 'Journal'" :title="$post->title" :lead="$post->subtitle" :crumbs="[['Blog', route('blog.index')], [$post->category?->name ?? 'Journal', $post->category ? route('blog.category', $post->category->slug) : null]]">
  <ul class="article-meta">
    <li><x-icon name="user" size="16" />{{ $author }}</li><li><x-icon name="calendar" size="16" />{{ $post->published_label }}</li>
    <li><x-icon name="clock" size="16" />{{ $post->reading_time }} min read</li><li><x-icon name="eye" size="16" />{{ number_format($post->views) }} views</li>
  </ul>
</x-page-hero>

<div class="container">
  <figure class="article-cover" data-reveal="clip"><img src="{{ $post->display_image_url }}" fetchpriority="high" alt="{{ $post->featured_image_alt ?: $post->title }}" decoding="async"></figure>
  <div class="article">
    <article id="article-body" class="prose">
      {!! add_heading_anchors($post->content) !!}
      @if($post->tags->isNotEmpty())<p class="tags">@foreach($post->tags as $tag)<a href="{{ route('blog.tag', $tag->slug) }}">#{{ $tag->name }}</a>@endforeach</p>@endif
    </article>
    <aside class="article__side">
      @if(count($toc))
        <div class="side-card"><h2>In this article</h2><nav class="toc" aria-label="Table of contents">@foreach($toc as $item)<a href="#{{ $item['id'] }}" @class(['toc--sub' => $item['level'] === 3])>{{ $item['text'] }}</a>@endforeach</nav></div>
      @endif
      <div class="side-card"><h2>Share</h2><div class="share">
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $url }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><x-icon name="linkedin" size="17" /></a>
        <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $text }}" target="_blank" rel="noopener" aria-label="Share on X"><x-icon name="twitter" size="16" /></a>
        <a href="https://api.whatsapp.com/send?text={{ $text }}%20{{ $url }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><x-icon name="whatsapp" size="18" /></a>
        <a href="mailto:?subject={{ rawurlencode($post->title) }}&body={{ $url }}" aria-label="Share by email"><x-icon name="mail" size="17" /></a>
      </div></div>
      <div class="side-card side-card--cta on-navy"><h2>Work with us</h2><p>Ready to turn attention into revenue?</p><a href="{{ route('contact') }}" class="btn btn--primary">Start a project</a></div>
    </aside>
  </div>
</div>

@if($related->isNotEmpty())
<section class="section section--soft"><div class="container">
  <div class="featured__head"><x-section-head eyebrow="Keep reading" title="More from" accent="the journal" /><a href="{{ route('blog.index') }}" class="btn btn--outline">All Articles <x-icon name="arrow-right" size="18" /></a></div>
  <div class="post-grid" data-stagger>@foreach($related as $i => $item)<x-post-card :post="$item" :index="$i + 1" />@endforeach</div>
</div></section>
@endif
@endsection
