@extends('admin.layouts.app')

@section('title', 'Categories')
@section('subtitle', $categories->count().' categories')

@section('actions')
  <a href="{{ route('admin.categories.create') }}" class="btn-primary btn-sm sm:!px-5 sm:!py-2.5 sm:!text-[13.5px]">
    <span class="material-symbols-outlined text-[18px]">add</span>
    <span class="hidden sm:inline">New category</span>
  </a>
@endsection

@section('content')
<div class="panel" data-anim-in>
  @if($categories->isEmpty())
    <div class="px-6 py-16 text-center">
      <span class="material-symbols-outlined mb-2 text-[38px] text-ink-700">sell</span>
      <p class="font-display text-[17px] font-bold text-white">No categories yet</p>
      <p class="mt-1 text-[13.5px] text-ink-500">Categories group your posts and power the blog navigation.</p>
      <a href="{{ route('admin.categories.create') }}" class="btn-primary mt-5">
        <span class="material-symbols-outlined text-[18px]">add</span> New category
      </a>
    </div>
  @else
    <div class="table-wrap">
      <table class="tbl">
        <thead>
          <tr>
            <th>Category</th>
            <th>Slug</th>
            <th class="text-right">Posts</th>
            <th>Status</th>
            <th>SEO</th>
            <th class="text-right">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($categories as $category)
            <tr>
              <td>
                <div class="flex items-center gap-3">
                  <span class="h-8 w-8 shrink-0 rounded-lg" style="background: {{ $category->color }}"></span>
                  <span class="min-w-0">
                    <a href="{{ route('admin.categories.edit', $category) }}"
                       class="block truncate text-[14px] font-semibold text-white hover:text-brand-300">{{ $category->name }}</a>
                    <span class="block max-w-[320px] truncate text-[12.5px] text-ink-600">{{ $category->description ?: 'No description' }}</span>
                  </span>
                </div>
              </td>
              <td class="font-mono text-[12.5px] text-ink-500">/blog/category/{{ $category->slug }}</td>
              <td class="text-right font-semibold tabular-nums">{{ $category->posts_count }}</td>
              <td>
                @if($category->is_active)
                  <span class="badge-green">Active</span>
                @else
                  <span class="badge-slate">Hidden</span>
                @endif
              </td>
              <td>
                @if($category->meta_title && $category->meta_description)
                  <span class="badge-green">Complete</span>
                @elseif($category->meta_title || $category->meta_description)
                  <span class="badge-amber">Partial</span>
                @else
                  <span class="badge-slate">Not set</span>
                @endif
              </td>
              <td>
                <div class="flex items-center justify-end gap-1">
                  <a href="{{ route('blog.category', $category->slug) }}" target="_blank" rel="noopener"
                     class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" title="View">
                    <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                  </a>
                  <a href="{{ route('admin.categories.edit', $category) }}"
                     class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white" title="Edit">
                    <span class="material-symbols-outlined text-[18px]">edit</span>
                  </a>
                  <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                        data-confirm="Delete the “{{ $category->name }}” category?">
                    @csrf @method('DELETE')
                    <button class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-red-500/12 hover:text-red-300" title="Delete">
                      <span class="material-symbols-outlined text-[18px]">delete</span>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
