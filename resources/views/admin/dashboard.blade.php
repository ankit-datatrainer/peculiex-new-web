@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Content, SEO and audience at a glance')

@section('content')
@php
  $accents = [
      'orange'  => ['ring' => 'text-brand-400',   'chip' => 'bg-brand-500/12 text-brand-300'],
      'blue'    => ['ring' => 'text-sky-400',     'chip' => 'bg-sky-500/12 text-sky-300'],
      'amber'   => ['ring' => 'text-amber-400',   'chip' => 'bg-amber-500/12 text-amber-300'],
      'emerald' => ['ring' => 'text-emerald-400', 'chip' => 'bg-emerald-500/12 text-emerald-300'],
  ];
  $healthColor = $seoHealth >= 80 ? '#34d399' : ($seoHealth >= 50 ? '#fbbf24' : '#f87171');
@endphp

{{-- ===================== WELCOME ===================== --}}
<section class="welcome mb-5" data-anim-in>
  <x-circuit />
  <div class="relative">
    <x-mark id="welcome-mark" />
    <h2>Welcome back, {{ auth()->user()->name }}</h2>
    <p>Publish, optimise and measure everything on {{ setting('site_name', 'Rank Metric Media') }} from here.</p>
  </div>
  <div class="welcome__links relative">
    <a href="{{ route('admin.posts.create') }}"><span class="material-symbols-outlined">edit_square</span><span>Write a blog post<small>With a live SEO score</small></span></a>
    <a href="{{ route('admin.contacts.index', ['status' => 'new']) }}"><span class="material-symbols-outlined">inbox</span><span>Reply to leads<small>{{ \App\Models\Contact::unread()->count() }} unread</small></span></a>
    <a href="{{ route('admin.seo.index') }}"><span class="material-symbols-outlined">travel_explore</span><span>Tune page SEO<small>Titles, schema, sitemap</small></span></a>
    <a href="{{ route('admin.settings.index') }}"><span class="material-symbols-outlined">settings</span><span>Edit site details<small>Logo, contact, socials</small></span></a>
  </div>
  <button type="button" class="welcome__close" data-welcome-close aria-label="Dismiss welcome panel"><span class="material-symbols-outlined text-[20px]">close</span></button>
</section>
<script>try{if(localStorage.getItem('admin-welcome')==='0')document.querySelector('.welcome').remove();}catch(e){}</script>

{{-- ===================== KPI ROW ===================== --}}
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
  @foreach($stats as $stat)
    @php $a = $accents[$stat['accent']]; @endphp
    <div class="stat-card {{ $a['ring'] }}" data-anim-card>
      <div class="relative flex items-start justify-between gap-3">
        <div class="min-w-0">
          <p class="text-[14px] font-semibold text-ink-400">{{ $stat['label'] }}</p>
          <p class="mt-2 font-display text-[30px] font-black leading-none tracking-tight text-white">{{ $stat['value'] }}</p>
          <p class="mt-2 truncate text-[12.5px] text-ink-500">{{ $stat['sub'] }}</p>
        </div>
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl {{ $a['chip'] }}">
          <span class="material-symbols-outlined text-[21px]">{{ $stat['icon'] }}</span>
        </span>
      </div>

      @if($stat['delta'] !== null)
        <p class="relative mt-3 inline-flex items-center gap-1 text-[12px] font-bold
                  {{ $stat['delta'] >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
          <span class="material-symbols-outlined text-[15px]">{{ $stat['delta'] >= 0 ? 'trending_up' : 'trending_down' }}</span>
          {{ $stat['delta'] >= 0 ? '+' : '' }}{{ $stat['delta'] }}%
          <span class="font-medium text-ink-600">vs last month</span>
        </p>
      @endif
    </div>
  @endforeach
</div>

{{-- ===================== AT A GLANCE + QUICK DRAFT ===================== --}}
<div class="mt-5 grid items-start gap-5 lg:grid-cols-2">
  <div class="panel" data-box="glance" data-anim-in>
    <div class="panel-head"><h2 class="panel-title">At a glance</h2><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></div>
    <div class="glance">
      @foreach([['posts', 'push_pin', 'admin.posts.index', 'post'], ['pages', 'description', 'admin.seo.index', 'page'], ['categories', 'sell', 'admin.categories.index', 'category'], ['leads', 'inbox', 'admin.contacts.index', 'lead'], ['subscribers', 'mail', 'admin.subscribers.index', 'subscriber'], ['team', 'group', 'admin.users.index', 'team member']] as [$k, $icon, $r, $word])
        <a href="{{ route($r) }}"><span class="material-symbols-outlined">{{ $icon }}</span>{{ number_format($glance[$k]) }} {{ Str::plural($word, $glance[$k]) }}</a>
      @endforeach
    </div>
    <p class="glance__foot">Laravel {{ app()->version() }} running the Rank Metric Media theme.</p>
  </div>

  <div class="panel" data-box="draft" data-anim-in>
    <div class="panel-head"><h2 class="panel-title">Quick draft</h2><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></div>
    <form method="POST" action="{{ route('admin.posts.store') }}" class="space-y-3 p-[18px]">
      @csrf
      <input type="hidden" name="status" value="draft"><input type="hidden" name="index_follow" value="1">
      <div><label for="qd-title" class="label">Title</label><input id="qd-title" name="title" required maxlength="190" class="input" value="{{ old('title') }}"></div>
      <div><label for="qd-content" class="label">Content</label><textarea id="qd-content" name="content" rows="2" class="input !min-h-20" placeholder="What’s on your mind?">{{ old('content') }}</textarea></div>
      <button class="btn-primary">Save draft</button>
    </form>
  </div>
</div>

{{-- ===================== CHART + SEO HEALTH ===================== --}}
<div class="mt-5 grid gap-5 xl:grid-cols-3">

  {{-- Traffic chart --}}
  <div class="panel xl:col-span-2" data-box="views" data-anim-in>
    <div class="panel-head">
      <div>
        <h2 class="panel-title">Article views</h2>
        <p class="mt-0.5 text-[12.5px] text-ink-500">
          <span data-chart-total class="font-bold text-ink-300">{{ number_format($series['total']) }}</span> views in range
        </p>
      </div>
      <div class="flex gap-1 rounded-full border border-white/10 p-1">
        @foreach([7 => '7D', 30 => '30D', 90 => '90D'] as $days => $label)
          <button data-chart-range="{{ $days }}"
                  class="rounded-full px-3 py-1 text-[12px] font-semibold transition
                         {{ $days === 30 ? 'bg-white/10 text-white' : 'text-ink-400 hover:text-white' }}">
            {{ $label }}
          </button>
        @endforeach
      </div>
      <span class="-ml-2"><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></span>
    </div>
    <div class="px-4 py-5">
      <div data-chart="{{ json_encode($series) }}"
           data-chart-url="{{ route('admin.analytics') }}"
           class="h-[240px] w-full"></div>
    </div>
  </div>

  {{-- SEO health --}}
  <div class="panel" data-box="seo" data-anim-in>
    <div class="panel-head">
      <h2 class="panel-title">SEO health</h2>
      <span class="flex items-center gap-2"><a href="{{ route('admin.seo.index') }}" class="text-[12.5px] font-semibold text-brand-link hover:underline">Manage →</a><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></span>
    </div>

    <div class="flex items-center gap-5 px-6 py-6">
      <div class="score-ring h-[92px] w-[92px] shrink-0"
           style="--score: {{ $seoHealth }}; --score-color: {{ $healthColor }};">
        <span class="relative z-10 font-display text-[26px] font-black" style="color: {{ $healthColor }}">
          <span data-count-to="{{ $seoHealth }}">0</span>
        </span>
      </div>
      <div class="min-w-0">
        <p class="font-display text-[16px] font-bold text-white">
          {{ $seoHealth >= 80 ? 'Strong' : ($seoHealth >= 50 ? 'Needs work' : 'Needs attention') }}
        </p>
        <p class="mt-1 text-[12.5px] leading-relaxed text-ink-500">
          Average on-page score across every published post and core page.
        </p>
      </div>
    </div>

    <div class="max-h-[240px] overflow-y-auto border-t border-white/8 px-4 py-3">
      @forelse($seoIssues as $issue)
        @php
          $sev = match($issue['severity']) {
              'high' => ['dot' => 'bg-red-400', 'chip' => 'badge-red', 'text' => 'High'],
              'medium' => ['dot' => 'bg-amber-400', 'chip' => 'badge-amber', 'text' => 'Medium'],
              default => ['dot' => 'bg-sky-400', 'chip' => 'badge-slate', 'text' => 'Low'],
          };
        @endphp
        <a href="{{ $issue['action'] }}" class="flex gap-3 rounded-xl px-2.5 py-3 transition hover:bg-white/4">
          <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $sev['dot'] }}"></span>
          <span class="min-w-0 flex-1">
            <span class="flex flex-wrap items-center gap-2">
              <span class="text-[13.5px] font-semibold text-ink-100">{{ $issue['title'] }}</span>
              <span class="{{ $sev['chip'] }}">{{ $sev['text'] }}</span>
            </span>
            <span class="mt-0.5 block text-[12px] leading-relaxed text-ink-500">{{ $issue['detail'] }}</span>
          </span>
        </a>
      @empty
        <div class="px-2.5 py-8 text-center">
          <span class="material-symbols-outlined mb-1 text-[28px] text-emerald-400">verified</span>
          <p class="text-[13.5px] font-semibold text-ink-200">No SEO issues found</p>
          <p class="mt-1 text-[12px] text-ink-500">Every page and post passes the core checks.</p>
        </div>
      @endforelse
    </div>
  </div>
</div>

{{-- ===================== LISTS ===================== --}}
<div class="mt-5 grid gap-5 lg:grid-cols-2 xl:grid-cols-3">

  {{-- Top posts --}}
  <div class="panel" data-box="top" data-anim-in>
    <div class="panel-head">
      <h2 class="panel-title">Top performing</h2>
      <span class="flex items-center gap-2"><a href="{{ route('admin.posts.index') }}" class="text-[12.5px] font-semibold text-brand-link hover:underline">All posts →</a><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></span>
    </div>
    <div class="divide-y divide-white/5">
      @forelse($topPosts as $i => $post)
        <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-white/[0.03]">
          <span class="w-5 shrink-0 font-display text-[15px] font-black text-ink-700">{{ $i + 1 }}</span>
          <span class="min-w-0 flex-1">
            <span class="block truncate text-[13.5px] font-semibold text-ink-100">{{ $post->title }}</span>
            <span class="block text-[12.5px] text-ink-600">{{ $post->published_label }}</span>
          </span>
          <span class="shrink-0 text-[12.5px] font-bold tabular-nums text-ink-300">{{ number_format($post->views) }}</span>
        </a>
      @empty
        <p class="px-5 py-8 text-center text-[13px] text-ink-600">No published posts yet.</p>
      @endforelse
    </div>
  </div>

  {{-- Recent posts --}}
  <div class="panel" data-box="recent" data-anim-in>
    <div class="panel-head">
      <h2 class="panel-title">Recently edited</h2>
      <span class="flex items-center gap-2"><a href="{{ route('admin.posts.create') }}" class="text-[12.5px] font-semibold text-brand-link hover:underline">New post →</a><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></span>
    </div>
    <div class="divide-y divide-white/5">
      @forelse($recentPosts as $post)
        <a href="{{ route('admin.posts.edit', $post) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-white/[0.03]">
          <span class="min-w-0 flex-1">
            <span class="block truncate text-[13.5px] font-semibold text-ink-100">{{ $post->title }}</span>
            <span class="block text-[12.5px] text-ink-600">{{ $post->category?->name ?? 'Uncategorised' }} · {{ $post->updated_at->diffForHumans() }}</span>
          </span>
          <span class="{{ $post->status === 'published' ? 'badge-green' : ($post->status === 'scheduled' ? 'badge-amber' : 'badge-slate') }}">
            {{ $post->status }}
          </span>
        </a>
      @empty
        <p class="px-5 py-8 text-center text-[13px] text-ink-600">Nothing here yet.</p>
      @endforelse
    </div>
  </div>

  {{-- Recent leads --}}
  <div class="panel lg:col-span-2 xl:col-span-1" data-box="leads" data-anim-in>
    <div class="panel-head">
      <h2 class="panel-title">Latest leads</h2>
      <span class="flex items-center gap-2"><a href="{{ route('admin.contacts.index') }}" class="text-[12.5px] font-semibold text-brand-link hover:underline">Inbox →</a><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></span>
    </div>
    <div class="divide-y divide-white/5">
      @forelse($recentLeads as $lead)
        <a href="{{ route('admin.contacts.show', $lead) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-white/[0.03]">
          <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/6 text-[12.5px] font-bold text-ink-300">
            {{ strtoupper(substr($lead->name, 0, 2)) }}
          </span>
          <span class="min-w-0 flex-1">
            <span class="block truncate text-[13.5px] font-semibold text-ink-100">{{ $lead->name }}</span>
            <span class="block truncate text-[12.5px] text-ink-600">{{ $lead->service ?: $lead->email }}</span>
          </span>
          @if($lead->status === 'new')
            <span class="badge-violet">New</span>
          @else
            <span class="shrink-0 text-[12.5px] text-ink-600">{{ $lead->created_at->diffForHumans(short: true) }}</span>
          @endif
        </a>
      @empty
        <p class="px-5 py-8 text-center text-[13px] text-ink-600">No enquiries yet.</p>
      @endforelse
    </div>
  </div>
</div>

{{-- ===================== CATEGORY MIX ===================== --}}
@if($categoryBreakdown->isNotEmpty())
  <div class="panel mt-5" data-box="mix" data-anim-in>
    <div class="panel-head">
      <h2 class="panel-title">Content mix by category</h2>
      <span class="flex items-center gap-2"><a href="{{ route('admin.categories.index') }}" class="text-[12.5px] font-semibold text-brand-link hover:underline">Manage →</a><button type="button" class="box-toggle" aria-label="Fold this box" aria-expanded="true"><span class="material-symbols-outlined text-[20px]">expand_less</span></button></span>
    </div>
    <div class="grid gap-4 px-6 py-5 sm:grid-cols-2 lg:grid-cols-3">
      @php $maxCount = max(1, $categoryBreakdown->max('posts_count')); @endphp
      @foreach($categoryBreakdown as $cat)
        <div>
          <div class="mb-1.5 flex items-center justify-between gap-2">
            <span class="flex items-center gap-2 text-[13px] font-semibold text-ink-200">
              <span class="h-2.5 w-2.5 rounded-full" style="background: {{ $cat->color }}"></span>
              {{ $cat->name }}
            </span>
            <span class="text-[12px] font-bold tabular-nums text-ink-400">{{ $cat->posts_count }}</span>
          </div>
          <div class="h-1.5 overflow-hidden rounded-full bg-white/6">
            <div class="h-full rounded-full transition-all duration-700"
                 style="width: {{ round($cat->posts_count / $maxCount * 100) }}%; background: {{ $cat->color }}"></div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endif
@endsection
