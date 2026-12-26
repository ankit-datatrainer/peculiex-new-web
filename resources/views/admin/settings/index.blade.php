@extends('admin.layouts.app')

@section('title', 'Site settings')
@section('subtitle', 'Brand, contact details, socials and site copy')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-5">
  @csrf @method('PUT')

  {{-- Tabs --}}
  <div data-tabs class="flex flex-wrap gap-1 rounded-full border border-white/10 p-1">
    @foreach(['brand' => 'Brand', 'contact' => 'Contact', 'social' => 'Socials', 'copy' => 'Site copy'] as $key => $label)
      <button type="button" data-tab="{{ $key }}"
              class="rounded-full px-4 py-2 text-[13px] font-semibold text-ink-400 transition hover:text-white">
        {{ $label }}
      </button>
    @endforeach
  </div>

  {{-- ===== Brand ===== --}}
  <div data-tab-panel="brand" class="panel p-5 sm:p-6">
    <h2 class="panel-title mb-1">Brand identity</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">The name shown in the navbar, footer, loader and page titles.</p>

    <div class="grid gap-4 lg:grid-cols-2">
      <div>
        <label for="site_name" class="label">Site name <span class="text-brand-400">*</span></label>
        <input id="site_name" name="site_name" type="text" required
               value="{{ old('site_name', setting('site_name', 'Rank Metric Media')) }}" class="input">
        @error('site_name')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div>
        <label for="site_tagline" class="label">Tagline</label>
        <input id="site_tagline" name="site_tagline" type="text"
               value="{{ old('site_tagline', setting('site_tagline')) }}" class="input"
               placeholder="Creative Digital Agency">
        <span class="field-hint">Shown under the brand name in the homepage loader.</span>
      </div>

      <div>
        <label for="nav_cta_label" class="label">Navbar button label</label>
        <input id="nav_cta_label" name="nav_cta_label" type="text"
               value="{{ old('nav_cta_label', setting('nav_cta_label', 'Talk')) }}" class="input">
      </div>

      <div class="lg:col-span-2 grid gap-4 sm:grid-cols-2">
        <div>
          <label for="site_logo_file" class="label">Logo</label>
          <input id="site_logo_file" name="site_logo_file" type="file" accept="image/*"
                 data-image-input="#logo-preview"
                 class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
          <div class="mt-3 flex items-center gap-3 rounded-xl border border-white/8 bg-white/[0.02] p-3">
            <img id="logo-preview" src="{{ upload_url(setting('site_logo')) ?? '' }}" alt=""
                 class="h-10 w-auto max-w-[140px] object-contain {{ setting('site_logo') ? '' : 'hidden' }}">
            @unless(setting('site_logo'))
              <span class="text-[12.5px] text-ink-600">No logo — the site name is used as text.</span>
            @endunless
          </div>
          @if(setting('site_logo'))
            <label class="mt-2 flex cursor-pointer items-center gap-2 text-[12.5px] text-ink-500 select-none">
              <input type="checkbox" name="remove_site_logo" value="1" class="accent-red-500"> Remove logo
            </label>
          @endif
        </div>

        <div>
          <label for="site_favicon_file" class="label">Favicon</label>
          <input id="site_favicon_file" name="site_favicon_file" type="file" accept="image/*"
                 data-image-input="#favicon-preview"
                 class="input !py-2.5 file:mr-3 file:rounded-full file:border-0 file:bg-white/8 file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-ink-200">
          <div class="mt-3 flex items-center gap-3 rounded-xl border border-white/8 bg-white/[0.02] p-3">
            <img id="favicon-preview" src="{{ upload_url(setting('site_favicon'), asset('assets/favicon.png')) }}" alt=""
                 class="h-8 w-8 rounded object-contain">
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ===== Contact ===== --}}
  <div data-tab-panel="contact" class="panel hidden p-5 sm:p-6">
    <h2 class="panel-title mb-1">Contact details</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">Used in the footer, contact page and Organization schema.</p>

    <div class="grid gap-4 lg:grid-cols-2">
      <div>
        <label for="contact_email" class="label">Email <span class="text-brand-400">*</span></label>
        <input id="contact_email" name="contact_email" type="email" required
               value="{{ old('contact_email', setting('contact_email')) }}" class="input">
        @error('contact_email')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div>
        <label for="contact_phone" class="label">Phone</label>
        <input id="contact_phone" name="contact_phone" type="text"
               value="{{ old('contact_phone', setting('contact_phone')) }}" class="input" placeholder="+91 …">
      </div>

      <div>
        <label for="contact_location" class="label">Footer location line</label>
        <input id="contact_location" name="contact_location" type="text"
               value="{{ old('contact_location', setting('contact_location')) }}" class="input"
               placeholder="Based in Delhi, India, Asia">
      </div>

      <div>
        <label for="contact_address" class="label">Street address</label>
        <input id="contact_address" name="contact_address" type="text"
               value="{{ old('contact_address', setting('contact_address')) }}" class="input">
      </div>

      <div>
        <label for="contact_city" class="label">City</label>
        <input id="contact_city" name="contact_city" type="text"
               value="{{ old('contact_city', setting('contact_city')) }}" class="input">
      </div>

      <div>
        <label for="contact_country" class="label">Country</label>
        <input id="contact_country" name="contact_country" type="text"
               value="{{ old('contact_country', setting('contact_country')) }}" class="input">
      </div>
    </div>
  </div>

  {{-- ===== Socials ===== --}}
  <div data-tab-panel="social" class="panel hidden p-5 sm:p-6">
    <h2 class="panel-title mb-1">Social profiles</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">Full URLs. Empty fields are hidden from the footer.</p>

    <div class="grid gap-4 lg:grid-cols-2">
      @foreach([
        'social_instagram' => ['Instagram', 'https://instagram.com/…'],
        'social_facebook'  => ['Facebook',  'https://facebook.com/…'],
        'social_linkedin'  => ['LinkedIn',  'https://linkedin.com/company/…'],
        'social_whatsapp'  => ['WhatsApp',  'https://api.whatsapp.com/send?phone=…'],
        'social_youtube'   => ['YouTube',   'https://youtube.com/@…'],
        'social_twitter'   => ['X / Twitter', 'https://x.com/…'],
      ] as $key => [$label, $placeholder])
        <div>
          <label for="{{ $key }}" class="label">{{ $label }}</label>
          <input id="{{ $key }}" name="{{ $key }}" type="url"
                 value="{{ old($key, setting($key)) }}" class="input" placeholder="{{ $placeholder }}">
          @error($key)<span class="field-error">{{ $message }}</span>@enderror
        </div>
      @endforeach
    </div>
  </div>

  {{-- ===== Copy ===== --}}
  <div data-tab-panel="copy" class="panel hidden p-5 sm:p-6">
    <h2 class="panel-title mb-1">Site copy</h2>
    <p class="mb-5 text-[12.5px] text-ink-500">Headings and blurbs across the footer, homepage and blog.</p>

    <div class="space-y-6">
      <div>
        <p class="mb-3 text-[14px] font-semibold text-ink-600">Footer</p>
        <div class="grid gap-4 lg:grid-cols-2">
          <div>
            <label for="footer_heading" class="label">Big heading</label>
            <input id="footer_heading" name="footer_heading" type="text"
                   value="{{ old('footer_heading', setting('footer_heading')) }}" class="input" placeholder="Let's Talk">
          </div>
          <div>
            <label for="footer_tagline" class="label">Bottom bar tagline</label>
            <input id="footer_tagline" name="footer_tagline" type="text"
                   value="{{ old('footer_tagline', setting('footer_tagline')) }}" class="input" placeholder="Built with Passion">
          </div>
          <div class="lg:col-span-2">
            <label for="footer_blurb" class="label">Brand blurb</label>
            <textarea id="footer_blurb" name="footer_blurb" rows="2" class="input !min-h-0">{{ old('footer_blurb', setting('footer_blurb')) }}</textarea>
          </div>
        </div>
      </div>

      <div class="border-t border-white/8 pt-6">
        <p class="mb-3 text-[14px] font-semibold text-ink-600">Homepage blog band</p>
        <div class="grid gap-4 lg:grid-cols-2">
          <div>
            <label for="home_blog_heading" class="label">Heading</label>
            <input id="home_blog_heading" name="home_blog_heading" type="text"
                   value="{{ old('home_blog_heading', setting('home_blog_heading')) }}" class="input">
          </div>
          <div>
            <label for="home_blog_sub" class="label">Sub-heading</label>
            <input id="home_blog_sub" name="home_blog_sub" type="text"
                   value="{{ old('home_blog_sub', setting('home_blog_sub')) }}" class="input">
          </div>
        </div>
      </div>

      <div class="border-t border-white/8 pt-6">
        <p class="mb-3 text-[14px] font-semibold text-ink-600">Blog &amp; newsletter</p>
        <div class="grid gap-4 lg:grid-cols-2">
          <div>
            <label for="blog_heading" class="label">Blog page title</label>
            <input id="blog_heading" name="blog_heading" type="text"
                   value="{{ old('blog_heading', setting('blog_heading')) }}" class="input" placeholder="The Journal">
          </div>
          <div>
            <label for="blog_lead" class="label">Blog intro line</label>
            <input id="blog_lead" name="blog_lead" type="text"
                   value="{{ old('blog_lead', setting('blog_lead')) }}" class="input">
          </div>
          <div>
            <label for="newsletter_heading" class="label">Newsletter heading</label>
            <input id="newsletter_heading" name="newsletter_heading" type="text"
                   value="{{ old('newsletter_heading', setting('newsletter_heading')) }}" class="input">
          </div>
          <div>
            <label for="newsletter_lead" class="label">Newsletter blurb</label>
            <input id="newsletter_lead" name="newsletter_lead" type="text"
                   value="{{ old('newsletter_lead', setting('newsletter_lead')) }}" class="input">
          </div>
        </div>
      </div>

      <div class="border-t border-white/8 pt-6">
        <p class="mb-3 text-[14px] font-semibold text-ink-600">Contact page form</p>
        <div class="grid gap-4 lg:grid-cols-2">
          <div>
            <label for="contact_form_heading" class="label">Form heading</label>
            <input id="contact_form_heading" name="contact_form_heading" type="text"
                   value="{{ old('contact_form_heading', setting('contact_form_heading')) }}" class="input">
          </div>
          <div>
            <label for="contact_form_sub" class="label">Form sub-heading</label>
            <input id="contact_form_sub" name="contact_form_sub" type="text"
                   value="{{ old('contact_form_sub', setting('contact_form_sub')) }}" class="input">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="flex flex-wrap gap-2">
    <button type="submit" class="btn-primary">
      <span class="material-symbols-outlined text-[18px]">save</span> Save settings
    </button>
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn-ghost">
      <span class="material-symbols-outlined text-[17px]">open_in_new</span> Preview site
    </a>
  </div>
</form>
@endsection
