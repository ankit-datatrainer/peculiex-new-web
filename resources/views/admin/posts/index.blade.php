@extends('admin.layouts.app')

@section('title', 'Blog posts')
@section('subtitle', $counts['published'].' published · '.$counts['draft'].' drafts')

@section('actions')
  <a href="{{ route('admin.posts.create') }}" class="btn-primary btn-sm sm:!px-5 sm:!py-2.5 sm:!text-[13.5px]">
    <span class="material-symbols-outlined text-[18px]">add</span>
    <span class="hidden sm:inline">New post</span>
  </a>
@endsection

@section('content')
<div class="panel" data-anim-in>

  {{-- Filter bar --}}
  <div class="flex flex-wrap items-center gap-3 border-b border-white/8 px-5 py-4">
    @php
      $filters = [
        ['label' => 'All', 'count' => $counts['all'], 'params' => []],
        ['label' => 'Published', 'count' => $counts['published'], 'params' => ['status' => 'published']],
        ['label' => 'Drafts', 'count' => $counts['draft'], 'params' => ['status' => 'draft']],
        ['label' => 'Scheduled', 'count' => $counts['scheduled'], 'params' => ['status' => 'scheduled']],
        ['label' => 'Trash', 'count' => $counts['trashed'], 'params' => ['trashed' => '1']],
      ];
    @endphp

    <div class="flex flex-wrap gap-1.5">
      @foreach($filters as $filter)
        @php
          $isActive = $filter['params']
              ? collect($filter['params'])->every(fn ($v, $k) => request()->query($k) === $v)
              : (! request()->hasAny(['status', 'trashed']));
        @endphp
        <a href="{{ route('admin.posts.index', $filter['params']) }}"
           class="rounded-full px-3.5 py-1.5 text-[12.5px] font-semibold transition
                  {{ $isActive ? 'bg-white/10 text-white' : 'text-ink-400 hover:bg-white/5 hover:text-white' }}">
          {{ $filter['label'] }}
          <span class="ml-1 text-[12.5px] text-ink-600">{{ $filter['count'] }}</span>
        </a>
      @endforeach
    </div>

    <form method="GET" class="ml-auto flex flex-wrap items-center gap-2">
      @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif

      <select name="category" class="input !w-auto !py-2 !text-[13px]" onchange="this.form.submit()">
        <option value="">All categories</option>
        @foreach($categories as $category)
          <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
        @endforeach
      </select>

      <div class="relative">
        <span class="material-symbols-outlined pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-ink-600">search</span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search posts…"
               class="input !w-[200px] !py-2 !pl-9 !text-[13px]">
      </div>
    </form>
  </div>

  @if($posts->isNotEmpty())
    {{-- Bulk actions: checkboxes in the table belong to this form --}}
    <form method="POST" action="{{ route('admin.posts.bulk') }}" id="bulk-form" class="flex items-center gap-2 border-b border-white/8 px-5 py-3"
          data-confirm="Move the selected posts to trash? You can restore them later." data-confirm-when="trash">
      @csrf @method('PATCH')
      <label for="bulk-action" class="sr-only">Bulk action</label>
      <select id="bulk-action" name="action" required class="input !w-auto !py-2 !text-[14px]">
        <option value="">Bulk actions</option>
        @if(request('trashed') === '1')<option value="restore">Restore</option>
        @else<option value="publish">Publish</option><option value="draft">Switch to draft</option><option value="trash">Move to trash</option>@endif
      </select>
      <button class="btn-ghost !py-2">Apply</button>
      <span class="ml-auto text-[14px] text-ink-400">{{ $posts->total() }} {{ Str::plural('item', $posts->total()) }}</span>
    </form>
  @endif

  {{-- Table --}}
  @if($posts->isEmpty())
    <div class="px-6 py-16 text-center">
      <span class="material-symbols-outlined mb-2 text-[38px] text-ink-700">article</span>
      <p class="font-display text-[17px] font-bold text-white">No posts found</p>
      <p class="mt-1 text-[13.5px] text-ink-500">
        {{ request()->hasAny(['q', 'status', 'category', 'trashed']) ? 'Try a different filter.' : 'Publish your first article to get started.' }}
      </p>
      <a href="{{ route('admin.posts.create') }}" class="btn-primary mt-5">
        <span class="material-symbols-outlined text-[18px]">add</span> New post
      </a>
    </div>
  @else
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th class="w-10 !pr-0"><input type="checkbox" class="check" data-check-all aria-label="Select all posts"></th>
            <th>Post</th>
            <th>Category</th>
            <th>Status</th>
            <th>SEO</th>
            <th class="text-right">Views</th>
            <th>Updated</th>
          </tr>
        </thead>
        <tbody>
          @foreach($posts as $post)
            @php
              $score = $post->seoScore();
              $scoreTone = $score >= 80 ? 'text-emerald-400' : ($score >= 50 ? 'text-amber-400' : 'text-red-400');
              $scoreBar = $score >= 80 ? 'bg-emerald-400' : ($score >= 50 ? 'bg-amber-400' : 'bg-red-400');
            @endphp
            <tr>
              <td class="!pr-0"><input type="checkbox" class="check" form="bulk-form" name="ids[]" value="{{ $post->id }}" data-check aria-label="Select {{ $post->title }}"></td>
              <td>
                <div class="flex items-center gap-3">
                  <span class="h-11 w-16 shrink-0 overflow-hidden rounded-lg bg-ink-850">
                    <img src="{{ $post->featured_image_url }}" alt="" class="h-full w-full object-cover" loading="lazy">
                  </span>
                  <div class="min-w-0">
                    <a href="{{ route('admin.posts.edit', $post) }}"
                       class="block max-w-[420px] truncate text-[14.5px] font-semibold text-white hover:text-brand-300">{{ $post->title }}</a>
                    <span class="block max-w-[420px] truncate text-[12.5px] text-ink-500">
                      /blog/{{ $post->slug }}@if($post->is_featured)<span class="ml-1.5 font-semibold text-amber-600">★ Featured</span>@endif
                    </span>
                    <div class="row-actions">
                      @if($post->trashed())
                        <form method="POST" action="{{ route('admin.posts.restore', $post->id) }}">@csrf @method('PATCH')<button>Restore</button></form>
                      @else
                        <a href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                        <form method="POST" action="{{ route('admin.posts.toggle-status', $post) }}">@csrf @method('PATCH')<button>{{ $post->status === 'published' ? 'Switch to draft' : 'Publish' }}</button></form>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="Move “{{ $post->title }}” to trash?">@csrf @method('DELETE')<button class="is-danger">Trash</button></form>
                        @if($post->status === 'published')<a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener">View</a>@endif
                      @endif
                    </div>
                  </div>
                </div>
              </td>

              <td>
                @if($post->category)
                  <span class="badge" style="background: {{ $post->category->color }}22; color: {{ $post->category->color }};">
                    {{ $post->category->name }}
                  </span>
                @else
                  <span class="text-[13px] text-ink-600">—</span>
                @endif
              </td>

              <td>
                @if($post->trashed())
                  <span class="badge-red">Trashed</span>
                @elseif($post->status === 'published')
                  <span class="badge-green">Live</span>
                @elseif($post->status === 'scheduled')
                  <span class="badge-amber">Scheduled</span>
                @else
                  <span class="badge-slate">Draft</span>
                @endif
              </td>

              <td>
                <div class="flex items-center gap-2">
                  <span class="h-1.5 w-12 overflow-hidden rounded-full bg-white/8">
                    <span class="block h-full rounded-full {{ $scoreBar }}" style="width: {{ $score }}%"></span>
                  </span>
                  <span class="text-[12px] font-bold tabular-nums {{ $scoreTone }}">{{ $score }}</span>
                </div>
              </td>

              <td class="text-right font-semibold tabular-nums">{{ number_format($post->views) }}</td>

              <td class="whitespace-nowrap text-[13px] text-ink-500">{{ $post->updated_at->diffForHumans(short: true) }}</td>

            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if($posts->hasPages())
      <div class="border-t border-white/8 px-5 py-4">
        {{ $posts->links('admin.partials.pagination') }}
      </div>
    @endif
  @endif
</div>
@endsection
