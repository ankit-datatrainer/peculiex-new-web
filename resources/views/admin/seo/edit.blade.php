@extends('admin.layouts.app')

@section('title', 'SEO · '.$page->label)
@section('subtitle', $page->path)

@section('actions')
  <a href="{{ url($page->path ?: '/') }}" target="_blank" rel="noopener" class="btn-ghost btn-sm">
    <span class="material-symbols-outlined text-[17px]">open_in_new</span>
    <span class="hidden sm:inline">View page</span>
  </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.seo.update', $page) }}" enctype="multipart/form-data"
      class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_340px]">
  @csrf @method('PUT')

  <div class="space-y-5">

    {{-- Search appearance --}}
    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-5">Search appearance</h2>

      <div class="space-y-4">
        <div>
          <label for="focus_keyword" class="label">Focus keyword</label>
          <input id="focus_keyword" name="focus_keyword" type="text"
                 value="{{ old('focus_keyword', $page->focus_keyword) }}" class="input"
                 placeholder="e.g. digital marketing agency delhi">
        </div>

        <div>
          <div class="flex items-center justify-between">
            <label for="meta_title" class="label !mb-0">Meta title</label>
            <span id="c-title" class="text-[12.5px] text-ink-600">0 / 60</span>
          </div>
          <input id="meta_title" name="meta_title" type="text"
                 value="{{ old('meta_title', $page->meta_title) }}" class="input mt-2"
                 placeholder="30–60 characters">
          @error('meta_title')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <div class="flex items-center justify-between">
            <label for="meta_description" class="label !mb-0">Meta description</label>
            <span id="c-desc" class="text-[12.5px] text-ink-600">0 / 160</span>
          </div>
          <textarea id="meta_description" name="meta_description" rows="3" class="input mt-2 !min-h-0"
                    placeholder="120–160 characters">{{ old('meta_description', $page->meta_description) }}</textarea>
          @error('meta_description')<span class="field-error">{{ $message }}</span>@enderror
        </div>

        <div>
          <label for="meta_keywords" class="label">Meta keywords</label>
          <input id="meta_keywords" name="meta_keywords" type="text"
                 value="{{ old('meta_keywords', $page->meta_keywords) }}" class="input"
                 placeholder="comma, separated, keywords">
        </div>

        <div>
          <label for="canonical_url" class="label">Canonical URL</label>
          <input id="canonical_url" name="canonical_url" type="url"
                 value="{{ old('canonical_url', $page->canonical_url) }}" class="input"
                 placeholder="Leave empty to use the page URL">
          @error('canonical_url')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </div>
    </div>

    {{-- Social --}}
    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-5">Social sharing (Open Graph)</h2>

      <div class="space-y-4">
        <div>
          <label for="og_title" class="label">Social title</label>
          <input id="og_title" name="og_title" type="text" value="{{ old('og_title', $page->og_title) }}"
                 class="input" placeholder="Defaults to the meta title">
        </div>

        <div>
          <label for="og_description" class="label">Social description</label>
          <textarea id="og_description" name="og_description" rows="2" class="input !min-h-0"
                    placeholder="Defaults to the meta description">{{ old('og_description', $page->og_description) }}</textarea>
        </div>

        <div>
          <label for="og_image_file" class="label">Share image (1200×630)</label>
          <input id="og_image_file" name="og_image_file" type="file" accept="image/*"
                 data-image-input="#og-preview"
                 class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
          <img id="og-preview" src="{{ $page->og_image_url ?? '' }}" alt=""
               class="mt-3 aspect-[1200/630] w-full rounded-xl border border-white/8 object-cover {{ $page->og_image ? '' : 'hidden' }}">
        </div>
      </div>
    </div>

    {{-- Structured data --}}
    <div class="panel p-5 sm:p-6">
      <h2 class="panel-title mb-2">Structured data</h2>
      <p class="mb-4 text-[12.5px] text-ink-500">
        Optional JSON-LD injected into this page's &lt;head&gt;. The site-wide Organization schema is always included.
      </p>
      <textarea id="schema_markup" name="schema_markup" rows="8" class="input font-mono !text-[12.5px]"
                placeholder='{"@@context":"https://schema.org","@@type":"WebPage","name":"…"}'>{{ old('schema_markup', $page->schema_markup) }}</textarea>
      @error('schema_markup')<span class="field-error">{{ $message }}</span>@enderror
    </div>
  </div>

  {{-- Sidebar --}}
  <div class="space-y-5">
    <div class="panel p-5 xl:sticky xl:top-[76px]">
      <h2 class="panel-title mb-4">Indexing &amp; sitemap</h2>

      <div class="space-y-4">
        <label class="flex cursor-pointer items-center gap-3 select-none">
          <input type="hidden" name="index_follow" value="0">
          <input type="checkbox" name="index_follow" value="1" class="switch-input sr-only"
                 @checked(old('index_follow', $page->index_follow))>
          <span class="switch"></span>
          <span class="min-w-0">
            <span class="block text-[13.5px] font-semibold text-ink-100">Allow indexing</span>
            <span class="block text-[12px] text-ink-500">Off adds noindex, nofollow</span>
          </span>
        </label>

        <div>
          <label for="sitemap_priority" class="label">Sitemap priority</label>
          <input id="sitemap_priority" name="sitemap_priority" type="number" step="0.1" min="0" max="1"
                 value="{{ old('sitemap_priority', $page->sitemap_priority) }}" class="input">
          <span class="field-hint">0.0 – 1.0 relative to other pages.</span>
        </div>

        <div>
          <label for="sitemap_frequency" class="label">Change frequency</label>
          <select id="sitemap_frequency" name="sitemap_frequency" class="input">
            @foreach(['always','hourly','daily','weekly','monthly','yearly','never'] as $freq)
              <option value="{{ $freq }}" @selected(old('sitemap_frequency', $page->sitemap_frequency) === $freq)>
                {{ ucfirst($freq) }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="flex flex-col gap-2 border-t border-white/8 pt-4">
          <button type="submit" class="btn-primary w-full">
            <span class="material-symbols-outlined text-[18px]">save</span> Save SEO
          </button>
          <a href="{{ route('admin.seo.index') }}" class="btn-ghost w-full">Back</a>
        </div>
      </div>
    </div>

    {{-- Live preview --}}
    <div class="panel p-5">
      <h2 class="panel-title mb-3">Google preview</h2>
      <div class="rounded-xl border border-white/8 bg-white p-4">
        <p class="truncate text-[12.5px] text-[#4d5156]">{{ url($page->path ?: '/') }}</p>
        <p id="p-title" class="mt-0.5 line-clamp-2 text-[17px] leading-snug text-[#1a0dab]"></p>
        <p id="p-desc" class="mt-1 line-clamp-3 text-[13px] leading-relaxed text-[#4d5156]"></p>
      </div>
    </div>
  </div>
</form>

@push('scripts')
<script>
(function () {
  const title = document.getElementById('meta_title');
  const desc  = document.getElementById('meta_description');
  const cT = document.getElementById('c-title');
  const cD = document.getElementById('c-desc');
  const pT = document.getElementById('p-title');
  const pD = document.getElementById('p-desc');

  const tone = (len, min, max) =>
    len === 0 ? 'text-ink-600' : (len >= min && len <= max ? 'text-emerald-400' : 'text-amber-400');

  function sync() {
    const tl = title.value.length, dl = desc.value.length;
    cT.textContent = `${tl} / 60`;
    cD.textContent = `${dl} / 160`;
    cT.className = 'text-[12.5px] font-semibold tabular-nums ' + tone(tl, 30, 60);
    cD.className = 'text-[12.5px] font-semibold tabular-nums ' + tone(dl, 120, 160);
    pT.textContent = title.value || 'Your page title appears here';
    pD.textContent = desc.value || 'Your meta description appears here.';
  }

  title.addEventListener('input', sync);
  desc.addEventListener('input', sync);
  sync();
})();
</script>
@endpush
@endsection
