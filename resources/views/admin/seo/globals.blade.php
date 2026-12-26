@extends('admin.layouts.app')

@section('title', 'Global SEO')
@section('subtitle', 'Site-wide defaults, verification and analytics')

@section('content')
<form method="POST" action="{{ route('admin.seo.globals.update') }}" enctype="multipart/form-data" class="space-y-5">
  @csrf @method('PUT')

  {{-- Tabs --}}
  <div data-tabs class="flex flex-wrap gap-1 rounded-full border border-white/10 p-1">
    @foreach(['defaults' => 'Defaults', 'verification' => 'Verification', 'analytics' => 'Analytics', 'advanced' => 'Advanced'] as $key => $label)
      <button type="button" data-tab="{{ $key }}"
              class="rounded-full px-4 py-2 text-[13px] font-semibold text-ink-400 transition hover:text-white">
        {{ $label }}
      </button>
    @endforeach
  </div>

  {{-- ===== Defaults ===== --}}
  <div data-tab-panel="defaults" class="panel p-5 sm:p-6">
    <h2 class="panel-title mb-1">Default meta tags</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">Used whenever a page or post has no meta of its own.</p>

    <div class="grid gap-4 lg:grid-cols-2">
      <div>
        <label for="seo_default_title" class="label">Default meta title</label>
        <input id="seo_default_title" name="seo_default_title" type="text"
               value="{{ old('seo_default_title', setting('seo_default_title')) }}" class="input">
      </div>

      <div>
        <label for="seo_title_suffix" class="label">Title suffix</label>
        <input id="seo_title_suffix" name="seo_title_suffix" type="text"
               value="{{ old('seo_title_suffix', setting('seo_title_suffix')) }}" class="input"
               placeholder="Rank Metric Media">
        <span class="field-hint">Appended as “Page title | Suffix”.</span>
      </div>

      <div class="lg:col-span-2">
        <label for="seo_default_description" class="label">Default meta description</label>
        <textarea id="seo_default_description" name="seo_default_description" rows="3" class="input !min-h-0">{{ old('seo_default_description', setting('seo_default_description')) }}</textarea>
      </div>

      <div class="lg:col-span-2">
        <label for="seo_default_keywords" class="label">Default keywords</label>
        <input id="seo_default_keywords" name="seo_default_keywords" type="text"
               value="{{ old('seo_default_keywords', setting('seo_default_keywords')) }}" class="input">
      </div>

      <div class="lg:col-span-2">
        <label for="seo_default_og_image_file" class="label">Default social share image</label>
        <input id="seo_default_og_image_file" name="seo_default_og_image_file" type="file" accept="image/*"
               data-image-input="#og-default-preview"
               class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
        <img id="og-default-preview" src="{{ upload_url(setting('seo_default_og_image')) ?? '' }}" alt=""
             class="mt-3 aspect-[1200/630] w-full max-w-md rounded-xl border border-white/8 object-cover {{ setting('seo_default_og_image') ? '' : 'hidden' }}">
      </div>

      <div>
        <label for="social_twitter_handle" class="label">Twitter / X handle</label>
        <input id="social_twitter_handle" name="social_twitter_handle" type="text"
               value="{{ old('social_twitter_handle', setting('social_twitter_handle')) }}" class="input"
               placeholder="@rankmetricmedia">
      </div>
    </div>
  </div>

  {{-- ===== Verification ===== --}}
  <div data-tab-panel="verification" class="panel hidden p-5 sm:p-6">
    <h2 class="panel-title mb-1">Search engine verification</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">Paste the content value from each provider's meta tag.</p>

    <div class="grid gap-4 lg:grid-cols-2">
      <div>
        <label for="seo_google_verification" class="label">Google Search Console</label>
        <input id="seo_google_verification" name="seo_google_verification" type="text"
               value="{{ old('seo_google_verification', setting('seo_google_verification')) }}" class="input"
               placeholder="google-site-verification content value">
      </div>

      <div>
        <label for="seo_bing_verification" class="label">Bing Webmaster Tools</label>
        <input id="seo_bing_verification" name="seo_bing_verification" type="text"
               value="{{ old('seo_bing_verification', setting('seo_bing_verification')) }}" class="input"
               placeholder="msvalidate.01 content value">
      </div>
    </div>

    <div class="mt-5 rounded-xl border border-white/8 bg-white/[0.02] p-4">
      <p class="mb-2 text-[12.5px] font-bold uppercase tracking-wider text-ink-500">Submit your sitemap</p>
      <p class="text-[13.5px] text-ink-300">
        Your sitemap is generated automatically at
        <a href="{{ route('sitemap') }}" target="_blank" rel="noopener" class="font-mono text-brand-300 hover:text-brand-200">{{ route('sitemap') }}</a>
      </p>
      <p class="mt-1 text-[12.5px] text-ink-500">
        robots.txt: <a href="{{ route('robots') }}" target="_blank" rel="noopener" class="font-mono text-brand-300 hover:text-brand-200">{{ route('robots') }}</a>
      </p>
    </div>
  </div>

  {{-- ===== Analytics ===== --}}
  <div data-tab-panel="analytics" class="panel hidden p-5 sm:p-6">
    <h2 class="panel-title mb-1">Analytics &amp; tracking</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">IDs are injected into the public site automatically.</p>

    <div class="grid gap-4 lg:grid-cols-3">
      <div>
        <label for="analytics_ga4_id" class="label">GA4 measurement ID</label>
        <input id="analytics_ga4_id" name="analytics_ga4_id" type="text"
               value="{{ old('analytics_ga4_id', setting('analytics_ga4_id')) }}" class="input" placeholder="G-XXXXXXXXXX">
      </div>

      <div>
        <label for="analytics_gtm_id" class="label">Google Tag Manager ID</label>
        <input id="analytics_gtm_id" name="analytics_gtm_id" type="text"
               value="{{ old('analytics_gtm_id', setting('analytics_gtm_id')) }}" class="input" placeholder="GTM-XXXXXXX">
      </div>

      <div>
        <label for="analytics_pixel_id" class="label">Meta Pixel ID</label>
        <input id="analytics_pixel_id" name="analytics_pixel_id" type="text"
               value="{{ old('analytics_pixel_id', setting('analytics_pixel_id')) }}" class="input" placeholder="000000000000000">
      </div>
    </div>
  </div>

  {{-- ===== Advanced ===== --}}
  <div data-tab-panel="advanced" class="panel hidden p-5 sm:p-6">
    <h2 class="panel-title mb-1">Advanced</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">Raw robots.txt and custom scripts. Only paste code you trust.</p>

    <div class="space-y-4">
      <div>
        <label for="seo_robots_txt" class="label">robots.txt</label>
        <textarea id="seo_robots_txt" name="seo_robots_txt" rows="8" class="input font-mono !text-[12.5px]"
                  placeholder="Leave empty to use the sensible default">{{ old('seo_robots_txt', setting('seo_robots_txt')) }}</textarea>
      </div>

      <div>
        <label for="seo_head_scripts" class="label">Custom &lt;head&gt; scripts</label>
        <textarea id="seo_head_scripts" name="seo_head_scripts" rows="5" class="input font-mono !text-[12.5px]">{{ old('seo_head_scripts', setting('seo_head_scripts')) }}</textarea>
      </div>

      <div>
        <label for="seo_body_scripts" class="label">Custom end-of-body scripts</label>
        <textarea id="seo_body_scripts" name="seo_body_scripts" rows="5" class="input font-mono !text-[12.5px]">{{ old('seo_body_scripts', setting('seo_body_scripts')) }}</textarea>
      </div>
    </div>
  </div>

  <div class="flex flex-wrap gap-2">
    <button type="submit" class="btn-primary">
      <span class="material-symbols-outlined text-[18px]">save</span> Save global SEO
    </button>
    <a href="{{ route('admin.seo.index') }}" class="btn-ghost">Back to SEO manager</a>
  </div>
</form>
@endsection
