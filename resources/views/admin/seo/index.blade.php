@extends('admin.layouts.app')

@section('title', 'SEO manager')
@section('subtitle', 'Per-page meta, structured data and sitemap control')

@section('actions')
  <a href="{{ route('admin.seo.globals') }}" class="btn-ghost btn-sm">
    <span class="material-symbols-outlined text-[17px]">tune</span>
    <span class="hidden sm:inline">Global settings</span>
  </a>
@endsection

@section('content')
@php
  $tone = fn (int $s) => $s >= 80 ? ['text-emerald-400', 'bg-emerald-400'] : ($s >= 50 ? ['text-amber-400', 'bg-amber-400'] : ['text-red-400', 'bg-red-400']);
  [$avgText, $avgBar] = $tone($averageScore);
@endphp

{{-- ===== Summary tiles ===== --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  <div class="stat-card text-brand-400" data-anim-card>
    <p class="text-[13.5px] font-semibold text-ink-500">Core page score</p>
    <p class="mt-2 font-display text-[30px] font-black leading-none {{ $avgText }}">
      <span data-count-to="{{ $averageScore }}">0</span><span class="text-[18px]">%</span>
    </p>
    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-white/8">
      <div class="h-full rounded-full {{ $avgBar }}" style="width: {{ $averageScore }}%"></div>
    </div>
  </div>

  @foreach([
    ['Published posts', $postStats['total'], 'article', 'text-sky-400'],
    ['Missing meta description', $postStats['missingMeta'], 'warning', 'text-amber-400'],
    ['Blocked from indexing', $postStats['noindex'], 'visibility_off', 'text-red-400'],
  ] as [$label, $value, $icon, $color])
    <div class="stat-card {{ $color }}" data-anim-card>
      <div class="relative flex items-start justify-between">
        <div>
          <p class="text-[13.5px] font-semibold text-ink-500">{{ $label }}</p>
          <p class="mt-2 font-display text-[30px] font-black leading-none text-white">{{ number_format($value) }}</p>
        </div>
        <span class="material-symbols-outlined text-[22px] {{ $color }}">{{ $icon }}</span>
      </div>
    </div>
  @endforeach
</div>

{{-- ===== Page table ===== --}}
<div class="panel mt-5" data-anim-in>
  <div class="panel-head">
    <div>
      <h2 class="panel-title">Core pages</h2>
      <p class="mt-0.5 text-[12.5px] text-ink-500">Meta tags, Open Graph, schema and sitemap weighting per page</p>
    </div>
    <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="btn-ghost btn-sm">
      <span class="material-symbols-outlined text-[17px]">map</span> View sitemap
    </a>
  </div>

  <div class="table-wrap">
    <table class="tbl">
      <thead>
        <tr>
          <th>Page</th>
          <th>Meta title</th>
          <th>Score</th>
          <th>Indexable</th>
          <th>Priority</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($pages as $page)
          @php [$t, $b] = $tone($page->seoScore()); @endphp
          <tr>
            <td>
              <a href="{{ route('admin.seo.edit', $page) }}" class="block text-[14px] font-semibold text-white hover:text-brand-300">{{ $page->label }}</a>
              <span class="text-[12.5px] text-ink-600">{{ $page->path }}</span>
            </td>
            <td>
              <span class="block max-w-[300px] truncate text-[13px] {{ $page->meta_title ? 'text-ink-200' : 'text-ink-600 italic' }}">
                {{ $page->meta_title ?: 'Not set' }}
              </span>
              <span class="text-[12.5px] {{ strlen((string) $page->meta_title) >= 30 && strlen((string) $page->meta_title) <= 60 ? 'text-emerald-500' : 'text-amber-500' }}">
                {{ strlen((string) $page->meta_title) }} chars
              </span>
            </td>
            <td>
              <div class="flex items-center gap-2">
                <span class="h-1.5 w-12 overflow-hidden rounded-full bg-white/8">
                  <span class="block h-full rounded-full {{ $b }}" style="width: {{ $page->seoScore() }}%"></span>
                </span>
                <span class="text-[12px] font-bold tabular-nums {{ $t }}">{{ $page->seoScore() }}</span>
              </div>
            </td>
            <td>
              @if($page->index_follow)
                <span class="badge-green">Index</span>
              @else
                <span class="badge-red">Noindex</span>
              @endif
            </td>
            <td class="text-[13px] tabular-nums text-ink-400">{{ number_format($page->sitemap_priority, 1) }} · {{ $page->sitemap_frequency }}</td>
            <td class="text-right">
              <a href="{{ route('admin.seo.edit', $page) }}" class="btn-ghost btn-sm">Edit</a>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

{{-- ===== Weakest posts ===== --}}
@if($weakestPosts->isNotEmpty())
  <div class="panel mt-5" data-anim-in>
    <div class="panel-head">
      <div>
        <h2 class="panel-title">Posts that need SEO attention</h2>
        <p class="mt-0.5 text-[12.5px] text-ink-500">Lowest on-page scores first — fix these for the fastest gains</p>
      </div>
      <a href="{{ route('admin.posts.index') }}" class="text-[12.5px] font-semibold text-brand-300 hover:text-brand-200">All posts →</a>
    </div>

    <div class="divide-y divide-white/5">
      @foreach($weakestPosts as $post)
        @php [$t, $b] = $tone($post->seoScore()); @endphp
        <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center gap-4 px-5 py-4 transition hover:bg-white/[0.03]">
          <span class="min-w-0 flex-1">
            <span class="block truncate text-[14px] font-semibold text-ink-100">{{ $post->title }}</span>
            <span class="mt-0.5 flex flex-wrap gap-2 text-[12.5px] text-ink-600">
              @if(blank($post->meta_description))<span class="text-amber-500">No meta description</span>@endif
              @if(blank($post->focus_keyword))<span class="text-amber-500">No focus keyword</span>@endif
              @if(blank($post->featured_image))<span class="text-amber-500">No featured image</span>@endif
              @if(! $post->index_follow)<span class="text-red-400">Noindex</span>@endif
            </span>
          </span>
          <span class="flex shrink-0 items-center gap-2">
            <span class="h-1.5 w-16 overflow-hidden rounded-full bg-white/8">
              <span class="block h-full rounded-full {{ $b }}" style="width: {{ $post->seoScore() }}%"></span>
            </span>
            <span class="w-8 text-right text-[13px] font-bold tabular-nums {{ $t }}">{{ $post->seoScore() }}</span>
          </span>
        </a>
      @endforeach
    </div>
  </div>
@endif
@endsection
