@extends('admin.layouts.app')

@section('title', $post->exists ? 'Edit post' : 'New post')
@section('subtitle', $post->exists ? $post->title : 'Write, optimise and publish')

@section('actions')
  @if($post->exists && $post->status === 'published')
    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noopener" class="btn-ghost btn-sm">
      <span class="material-symbols-outlined text-[17px]">open_in_new</span>
      <span class="hidden sm:inline">View live</span>
    </a>
  @endif
@endsection

@section('content')
<form method="POST"
      action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
      enctype="multipart/form-data"
      class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_360px]">
  @csrf
  @if($post->exists) @method('PUT') @endif

  {{-- Hidden signal for the live SEO scorer --}}
  <input type="hidden" data-seo-has-image value="{{ $post->featured_image ? '1' : '0' }}">

  {{-- ================= MAIN COLUMN ================= --}}
  <div class="min-w-0 space-y-5">

    {{-- Title + slug --}}
    <div class="panel p-5 sm:p-6">
      <label for="title" class="label">Post title <span class="text-brand-400">*</span></label>
      <input id="title" name="title" type="text" required
             value="{{ old('title', $post->title) }}"
             data-slug-source data-seo-title
             class="input !text-[19px] !font-semibold"
             placeholder="Write a headline that earns the click">
      @error('title')<span class="field-error">{{ $message }}</span>@enderror

      <div class="mt-4">
        <label for="slug" class="label">URL slug</label>
        <div class="flex items-center gap-2 rounded-xl border border-white/10 bg-ink-850 px-3 focus-within:border-brand-400 focus-within:ring-4 focus-within:ring-brand-500/15">
          <span class="shrink-0 text-[13px] text-ink-600">/blog/</span>
          <input id="slug" name="slug" type="text"
                 value="{{ old('slug', $post->slug) }}"
                 data-slug-target
                 data-check-url="{{ route('admin.posts.slug-check') }}"
                 data-ignore="{{ $post->id }}"
                 class="w-full bg-transparent py-3 text-[14.5px] text-white placeholder:text-ink-600 focus:outline-none"
                 placeholder="auto-generated-from-title">
        </div>
        <span data-slug-status class="field-hint"></span>
        @error('slug')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div class="mt-4">
        <label for="subtitle" class="label">Standfirst / subtitle</label>
        <input id="subtitle" name="subtitle" type="text" value="{{ old('subtitle', $post->subtitle) }}"
               class="input" placeholder="One line that sets up the article">
      </div>
    </div>

    {{-- Content editor --}}
    <div class="panel">
      <div class="panel-head !py-3">
        <h2 class="panel-title">Content</h2>
        <span data-word-count class="text-[12px] font-semibold text-ink-500">0 words · 1 min read</span>
      </div>

      {{-- Toolbar --}}
      <div data-editor-toolbar class="flex flex-wrap items-center gap-1 border-b border-white/8 px-3 py-2">
        @php
          $tools = [
            ['bold', 'format_bold', 'Bold', null],
            ['italic', 'format_italic', 'Italic', null],
            ['underline', 'format_underlined', 'Underline', null],
            ['|', '', '', null],
            ['formatBlock', 'title', 'Heading 2', 'h2'],
            ['formatBlock', 'text_fields', 'Heading 3', 'h3'],
            ['formatBlock', 'notes', 'Paragraph', 'p'],
            ['formatBlock', 'format_quote', 'Quote', 'blockquote'],
            ['|', '', '', null],
            ['insertUnorderedList', 'format_list_bulleted', 'Bullet list', null],
            ['insertOrderedList', 'format_list_numbered', 'Numbered list', null],
            ['|', '', '', null],
            ['createLink', 'link', 'Insert link', null],
            ['insertImage', 'image', 'Insert image', null],
            ['insertHorizontalRule', 'horizontal_rule', 'Divider', null],
            ['|', '', '', null],
            ['removeFormat', 'format_clear', 'Clear formatting', null],
          ];
        @endphp

        @foreach($tools as [$cmd, $icon, $label, $value])
          @if($cmd === '|')
            <span class="mx-1 h-5 w-px bg-white/10"></span>
          @else
            <button type="button" data-cmd="{{ $cmd }}" @if($value) data-value="{{ $value }}" @endif
                    title="{{ $label }}" aria-label="{{ $label }}"
                    class="grid h-8 w-8 place-items-center rounded-lg text-ink-400 transition hover:bg-white/8 hover:text-white">
              <span class="material-symbols-outlined text-[18px]">{{ $icon }}</span>
            </button>
          @endif
        @endforeach

        <input type="file" accept="image/*" class="hidden"
               data-editor-image data-url="{{ route('admin.media.store') }}">
      </div>

      <div class="p-4">
        <div contenteditable="true"
             data-editor="#content-field"
             data-placeholder="Start writing… Use the toolbar for headings, lists, quotes and images."
             class="editor-content"></div>
        <textarea id="content-field" name="content" class="hidden">{{ old('content', $post->content) }}</textarea>
        @error('content')<span class="field-error">{{ $message }}</span>@enderror
      </div>
    </div>

    {{-- ================= SEO PANEL ================= --}}
    <div class="panel" data-seo-analyzer>
      <div class="panel-head">
        <div class="flex items-center gap-3">
          <h2 class="panel-title">Search engine optimisation</h2>
          <span data-seo-verdict class="text-[12px] font-bold"></span>
        </div>
        <div class="score-ring h-12 w-12" data-seo-dial style="--score:0; --score-color:#f87171;">
          <span class="relative z-10 font-display text-[14px] font-black" data-seo-dial-value>0</span>
        </div>
      </div>

      <div class="grid gap-6 px-5 py-5 sm:px-6 lg:grid-cols-[minmax(0,1fr)_300px]">

        {{-- Fields --}}
        <div class="space-y-4">
          <div>
            <label for="focus_keyword" class="label">Focus keyword</label>
            <input id="focus_keyword" name="focus_keyword" type="text"
                   value="{{ old('focus_keyword', $post->focus_keyword) }}"
                   data-seo-focus-keyword class="input"
                   placeholder="e.g. influencer marketing roi">
            <span class="field-hint">The single phrase this article should rank for.</span>
          </div>

          <div>
            <div class="flex items-center justify-between">
              <label for="meta_title" class="label !mb-0">Meta title</label>
              <span data-char-count="#meta_title" data-min="30" data-max="60" class="text-[12.5px] text-ink-600"></span>
            </div>
            <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $post->meta_title) }}"
                   data-seo-meta-title class="input mt-2" placeholder="Defaults to the post title">
          </div>

          <div>
            <div class="flex items-center justify-between">
              <label for="meta_description" class="label !mb-0">Meta description</label>
              <span data-char-count="#meta_description" data-min="120" data-max="160" class="text-[12.5px] text-ink-600"></span>
            </div>
            <textarea id="meta_description" name="meta_description" rows="3"
                      data-seo-meta-description class="input mt-2 !min-h-0"
                      placeholder="120–160 characters that earn the click from search results">{{ old('meta_description', $post->meta_description) }}</textarea>
          </div>

          <div>
            <label for="meta_keywords" class="label">Meta keywords</label>
            <input id="meta_keywords" name="meta_keywords" type="text"
                   value="{{ old('meta_keywords', $post->meta_keywords) }}"
                   data-seo-meta-keywords class="input"
                   placeholder="comma, separated, supporting, terms">
          </div>

          <div>
            <label for="canonical_url" class="label">Canonical URL</label>
            <input id="canonical_url" name="canonical_url" type="url"
                   value="{{ old('canonical_url', $post->canonical_url) }}"
                   class="input" placeholder="Leave empty to use this post's URL">
            <span class="field-hint">Only set this if the content is republished from elsewhere.</span>
          </div>

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="og_title" class="label">Social title</label>
              <input id="og_title" name="og_title" type="text" value="{{ old('og_title', $post->og_title) }}"
                     class="input" placeholder="Defaults to meta title">
            </div>
            <div>
              <label for="twitter_card" class="label">Twitter card</label>
              <select id="twitter_card" name="twitter_card" class="input">
                <option value="summary_large_image" @selected(old('twitter_card', $post->twitter_card) === 'summary_large_image')>Large image</option>
                <option value="summary" @selected(old('twitter_card', $post->twitter_card) === 'summary')>Summary</option>
              </select>
            </div>
          </div>

          <div>
            <label for="og_description" class="label">Social description</label>
            <textarea id="og_description" name="og_description" rows="2" class="input !min-h-0"
                      placeholder="Defaults to the meta description">{{ old('og_description', $post->og_description) }}</textarea>
          </div>

          <div>
            <label for="og_image" class="label">Social share image (1200×630)</label>
            <input id="og_image" name="og_image" type="file" accept="image/*"
                   class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
            @if($post->og_image)
              <img src="{{ $post->og_image_url }}" alt="" class="mt-3 h-24 w-full rounded-lg object-cover">
            @endif
          </div>

          <div>
            <label for="schema_markup" class="label">Custom schema (JSON-LD)</label>
            <textarea id="schema_markup" name="schema_markup" rows="4"
                      class="input font-mono !text-[12.5px]"
                      placeholder="Leave empty to auto-generate BlogPosting schema">{{ old('schema_markup', $post->schema_markup) }}</textarea>
            @error('schema_markup')<span class="field-error">{{ $message }}</span>@enderror
          </div>

          <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-white/8 bg-white/[0.02] px-4 py-3 select-none">
            <input type="hidden" name="index_follow" value="0">
            <input type="checkbox" name="index_follow" value="1" class="switch-input sr-only"
                   @checked(old('index_follow', $post->index_follow ?? true))>
            <span class="switch"></span>
            <span class="min-w-0">
              <span class="block text-[13.5px] font-semibold text-ink-100">Allow search engines to index this post</span>
              <span class="block text-[12px] text-ink-500">Turn off to add noindex, nofollow.</span>
            </span>
          </label>
        </div>

        {{-- SERP preview + checklist --}}
        <div class="space-y-5">
          <div>
            <p class="label">Google preview</p>
            <div class="rounded-xl border border-white/8 bg-white p-4">
              <p data-serp-url class="truncate text-[12.5px] text-[#4d5156]"></p>
              <p data-serp-title class="mt-0.5 line-clamp-2 text-[17px] leading-snug text-[#1a0dab]"></p>
              <p data-serp-desc class="mt-1 line-clamp-3 text-[13px] leading-relaxed text-[#4d5156]"></p>
            </div>
          </div>

          <div>
            <p class="label">On-page checklist</p>
            <ul data-seo-checks class="rounded-xl border border-white/8 bg-white/[0.02] px-3 py-2"></ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ================= SIDEBAR ================= --}}
  <div class="space-y-5">

    {{-- Publish box --}}
    <div class="panel p-5 xl:sticky xl:top-[76px]">
      <h2 class="panel-title mb-4">Publish</h2>

      <div class="space-y-4">
        <div>
          <label for="status" class="label">Status</label>
          <select id="status" name="status" class="input">
            @foreach(['draft' => 'Draft', 'published' => 'Published', 'scheduled' => 'Scheduled'] as $value => $label)
              <option value="{{ $value }}" @selected(old('status', $post->status) === $value)>{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <div>
          <label for="published_at" class="label">Publish date</label>
          <input id="published_at" name="published_at" type="datetime-local"
                 value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\TH:i')) }}"
                 class="input">
          <span class="field-hint">Required when the status is “Scheduled”.</span>
        </div>

        <label class="flex cursor-pointer items-center gap-3 select-none">
          <input type="hidden" name="is_featured" value="0">
          <input type="checkbox" name="is_featured" value="1" class="switch-input sr-only"
                 @checked(old('is_featured', $post->is_featured))>
          <span class="switch"></span>
          <span class="text-[13.5px] text-ink-200">Feature this post</span>
        </label>

        @if($post->exists)
          <div class="grid grid-cols-2 gap-2 border-t border-white/8 pt-4 text-[12px]">
            <div><span class="block text-ink-600">Views</span><span class="font-bold text-ink-200">{{ number_format($post->views) }}</span></div>
            <div><span class="block text-ink-600">Reading time</span><span class="font-bold text-ink-200">{{ $post->reading_time }} min</span></div>
            <div><span class="block text-ink-600">Created</span><span class="font-bold text-ink-200">{{ $post->created_at->format('M j, Y') }}</span></div>
            <div><span class="block text-ink-600">Updated</span><span class="font-bold text-ink-200">{{ $post->updated_at->diffForHumans(short: true) }}</span></div>
          </div>
        @endif

        <div class="flex flex-col gap-2 border-t border-white/8 pt-4">
          <button type="submit" class="btn-primary w-full">
            <span class="material-symbols-outlined text-[18px]">save</span>
            {{ $post->exists ? 'Save changes' : 'Create post' }}
          </button>
          <a href="{{ route('admin.posts.index') }}" class="btn-ghost w-full">Cancel</a>
        </div>
      </div>
    </div>

    {{-- Featured image --}}
    <div class="panel p-5">
      <h2 class="panel-title mb-4">Featured image</h2>

      <div class="mb-3 overflow-hidden rounded-xl border border-white/8 bg-ink-850">
        <img id="featured-preview"
             src="{{ $post->featured_image ? $post->featured_image_url : '' }}"
             alt=""
             class="aspect-video w-full object-cover {{ $post->featured_image ? '' : 'hidden' }}">
        <div id="featured-placeholder" class="grid aspect-video place-items-center text-ink-600 {{ $post->featured_image ? 'hidden' : '' }}">
          <span class="material-symbols-outlined text-[32px]">add_photo_alternate</span>
        </div>
      </div>

      <input type="file" name="featured_image" accept="image/*"
             data-image-input="#featured-preview"
             class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
      @error('featured_image')<span class="field-error">{{ $message }}</span>@enderror

      <div class="mt-3">
        <label for="featured_image_alt" class="label">Alt text</label>
        <input id="featured_image_alt" name="featured_image_alt" type="text"
               value="{{ old('featured_image_alt', $post->featured_image_alt) }}"
               data-seo-image-alt class="input" placeholder="Describe the image">
      </div>

      <div class="mt-3">
        <label for="featured_image_url" class="label">…or paste an image URL</label>
        <input id="featured_image_url" name="featured_image_url" type="text"
               value="{{ old('featured_image_url', \Illuminate\Support\Str::startsWith((string)$post->featured_image, ['http://', 'https://', '//']) ? $post->featured_image : '') }}"
               class="input !text-[13px]" placeholder="https://images.unsplash.com/…">
        <span class="field-hint">Supports direct image links (PNG, JPG, WebP, etc.)</span>
      </div>

      @if($post->featured_image)
        <label class="mt-3 flex cursor-pointer items-center gap-2 text-[12.5px] text-ink-500 select-none">
          <input type="checkbox" name="remove_featured_image" value="1" class="accent-red-500">
          Remove current image
        </label>
      @endif

      <script>
        document.addEventListener('DOMContentLoaded', function () {
          const urlInput = document.getElementById('featured_image_url');
          const preview = document.getElementById('featured-preview');
          const placeholder = document.getElementById('featured-placeholder');
          const fileInput = document.querySelector('input[name="featured_image"]');
          if (urlInput && preview) {
            urlInput.addEventListener('input', function () {
              const val = urlInput.value.trim();
              if (val && (val.startsWith('http://') || val.startsWith('https://') || val.startsWith('//') || val.startsWith('/'))) {
                preview.src = val;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
              } else if (!val && (!fileInput || !fileInput.files?.length)) {
                @if(!$post->featured_image)
                  preview.classList.add('hidden');
                  if (placeholder) placeholder.classList.remove('hidden');
                @endif
              }
            });
          }
          if (fileInput && preview) {
            fileInput.addEventListener('change', function () {
              if (fileInput.files && fileInput.files[0]) {
                if (placeholder) placeholder.classList.add('hidden');
              }
            });
          }
        });
      </script>
    </div>

    {{-- Organisation --}}
    <div class="panel p-5">
      <h2 class="panel-title mb-4">Organise</h2>

      <div class="space-y-4">
        <div>
          <label for="category_id" class="label">Category</label>
          <select id="category_id" name="category_id" class="input">
            <option value="">Uncategorised</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          <span class="field-hint">
            <a href="{{ route('admin.categories.create') }}" class="text-brand-300 hover:text-brand-200">+ Add a category</a>
          </span>
        </div>

        <div>
          <label for="tags" class="label">Tags</label>
          <input id="tags" name="tags" type="text" list="tag-options"
                 value="{{ old('tags', $post->exists ? $post->tags->pluck('name')->implode(', ') : '') }}"
                 class="input" placeholder="seo, paid social, brand">
          <datalist id="tag-options">
            @foreach($allTags as $tag)<option value="{{ $tag }}"></option>@endforeach
          </datalist>
          <span class="field-hint">Comma separated, up to 12.</span>
        </div>

        <div>
          <label for="excerpt" class="label">Excerpt</label>
          <textarea id="excerpt" name="excerpt" rows="3" class="input !min-h-0"
                    placeholder="Auto-generated from the content if left empty">{{ old('excerpt', $post->excerpt) }}</textarea>
        </div>
      </div>
    </div>
  </div>
</form>

@if($post->exists)
  <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="mt-5"
        data-confirm="Move “{{ $post->title }}” to trash?">
    @csrf @method('DELETE')
    <button class="btn-danger btn-sm">
      <span class="material-symbols-outlined text-[17px]">delete</span>
      Move to trash
    </button>
  </form>
@endif
@endsection
