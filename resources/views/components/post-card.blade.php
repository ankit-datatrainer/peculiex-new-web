@props(['post', 'index' => 0])
<article class="post-card">
  <a href="{{ route('blog.show', $post->slug) }}" class="post-card__media" tabindex="-1" aria-hidden="true" data-cursor="Read">
    <img src="{{ $post->display_image_url }}" alt="{{ $post->featured_image_alt ?: $post->title }}" loading="{{ $index < 1 ? 'eager' : 'lazy' }}" decoding="async">
  </a>
  <div class="post-card__body">
    <p class="post-card__meta">
      @if($post->category)<a href="{{ route('blog.category', $post->category->slug) }}">{{ $post->category->name }}</a>@endif
      <span><x-icon name="calendar" size="14" />{{ $post->published_label }}</span>
      <span><x-icon name="clock" size="14" />{{ $post->reading_time }} min read</span>
    </p>
    <h3><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h3>
    <p class="post-card__excerpt">{{ $post->excerpt }}</p>
    <a href="{{ route('blog.show', $post->slug) }}" class="link-arrow" aria-label="Read {{ $post->title }}">Read full article <x-icon name="arrow-right" size="17" /></a>
  </div>
</article>
