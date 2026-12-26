<?php echo '<?xml version="1.0" encoding="UTF-8"?>'."\n"; ?>
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
  <channel>
    <title>{{ setting('site_name', 'Rank Metric Media') }} — Journal</title>
    <link>{{ route('blog.index') }}</link>
    <description>{{ setting('blog_lead', 'Field notes on marketing, media and growth.') }}</description>
    <language>en</language>
    <atom:link href="{{ route('blog.feed') }}" rel="self" type="application/rss+xml"/>
@foreach($posts as $post)
    <item>
      <title>{{ $post->title }}</title>
      <link>{{ route('blog.show', $post->slug) }}</link>
      <guid isPermaLink="true">{{ route('blog.show', $post->slug) }}</guid>
      <pubDate>{{ optional($post->published_at)->toRfc2822String() }}</pubDate>
      <description>{{ $post->excerpt }}</description>
    </item>
@endforeach
  </channel>
</rss>
