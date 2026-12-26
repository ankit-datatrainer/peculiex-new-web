@extends('admin.layouts.app')

@section('title', $category->exists ? 'Edit category' : 'New category')
@section('subtitle', $category->exists ? $category->name : 'Group your posts and power blog navigation')

@section('content')
<form method="POST"
      action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
      class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_320px]">
  @csrf
  @if($category->exists) @method('PUT') @endif

  <div class="space-y-5">
    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-5">Details</h2>

      <div class="space-y-4">
        <div>
          <label for="name" class="label">Name <span class="text-brand-400">*</span></label>
          <input id="name" name="name" type="text" required value="{{ old('name', $category->name) }}"
                 class="input" placeholder="e.g. Performance Marketing">
          @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <label for="slug" class="label">Slug</label>
          <div class="flex items-center gap-2 rounded-xl border border-white/10 bg-ink-850 px-3 focus-within:border-brand-400 focus-within:ring-4 focus-within:ring-brand-500/15">
            <span class="shrink-0 text-[13px] text-ink-600">/blog/category/</span>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}"
                   class="w-full bg-transparent py-3 text-[14.5px] text-white placeholder:text-ink-600 focus:outline-none"
                   placeholder="auto-generated">
          </div>
          @error('slug')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <label for="description" class="label">Description</label>
          <textarea id="description" name="description" rows="3" class="input !min-h-0"
                    placeholder="Shown at the top of the category archive">{{ old('description', $category->description) }}</textarea>
        </div>
      </div>
    </div>

    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-1">Category SEO</h2>
      <p class="mb-5 text-[12.5px] text-ink-500">Controls how the category archive page appears in search.</p>

      <div class="space-y-4">
        <div>
          <label for="meta_title" class="label">Meta title</label>
          <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $category->meta_title) }}"
                 class="input" placeholder="Defaults to the category name">
        </div>

        <div>
          <label for="meta_description" class="label">Meta description</label>
          <textarea id="meta_description" name="meta_description" rows="3" class="input !min-h-0"
                    placeholder="120–160 characters">{{ old('meta_description', $category->meta_description) }}</textarea>
        </div>

        <div>
          <label for="meta_keywords" class="label">Meta keywords</label>
          <input id="meta_keywords" name="meta_keywords" type="text"
                 value="{{ old('meta_keywords', $category->meta_keywords) }}" class="input"
                 placeholder="comma, separated, keywords">
        </div>
      </div>
    </div>
  </div>

  <div class="space-y-5">
    <div class="panel p-5 xl:sticky xl:top-[76px]">
      <h2 class="panel-title mb-4">Appearance</h2>

      <div class="space-y-4">
        <div>
          <label for="color" class="label">Accent colour</label>
          <div class="flex items-center gap-3">
            <input id="color" name="color" type="color" value="{{ old('color', $category->color ?: '#C2410C') }}"
                   class="h-11 w-14 cursor-pointer rounded-lg border border-white/10 bg-ink-850 p-1">
            <input type="text" value="{{ old('color', $category->color ?: '#C2410C') }}"
                   class="input font-mono !text-[13px]" readonly id="color-text">
          </div>
          <span class="field-hint">Used for the badge on post cards.</span>
        </div>

        <div>
          <label for="sort_order" class="label">Sort order</label>
          <input id="sort_order" name="sort_order" type="number" min="0" max="999"
                 value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="input">
          <span class="field-hint">Lower numbers appear first.</span>
        </div>

        <label class="flex cursor-pointer items-center gap-3 select-none">
          <input type="hidden" name="is_active" value="0">
          <input type="checkbox" name="is_active" value="1" class="switch-input sr-only"
                 @checked(old('is_active', $category->is_active ?? true))>
          <span class="switch"></span>
          <span class="text-[13.5px] text-ink-200">Visible on the site</span>
        </label>

        <div class="flex flex-col gap-2 border-t border-white/8 pt-4">
          <button type="submit" class="btn-primary w-full">
            <span class="material-symbols-outlined text-[18px]">save</span>
            {{ $category->exists ? 'Save changes' : 'Create category' }}
          </button>
          <a href="{{ route('admin.categories.index') }}" class="btn-ghost w-full">Cancel</a>
        </div>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
  const picker = document.getElementById('color');
  const text = document.getElementById('color-text');
  picker?.addEventListener('input', () => { text.value = picker.value.toUpperCase(); });
</script>
@endpush
@endsection
