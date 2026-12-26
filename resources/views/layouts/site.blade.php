@php
    $seo = $seo ?? \App\Support\Seo::withDefaults([]);
    $brand = setting('site_name', 'Rank Metric Media');
    $favicon = upload_url(setting('site_favicon'), asset('assets/favicon.png'));
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag();
@endphp
<!DOCTYPE html>
<html lang="en-IN">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>

  {{-- ===== SEO (managed from Admin → SEO) ===== --}}
  <title>{{ $seo['title'] }}</title>
  <meta name="description" content="{{ $seo['description'] }}"/>
  @if(filled($seo['keywords']))
    <meta name="keywords" content="{{ $seo['keywords'] }}"/>
  @endif
  <meta name="robots" content="{{ $seo['robots'] }}{{ str_starts_with($seo['robots'], 'index') ? ', max-image-preview:large' : '' }}"/>
  <link rel="canonical" href="{{ $seo['canonical'] }}"/>

  <meta property="og:site_name" content="{{ $seo['site_name'] }}"/>
  <meta property="og:type" content="{{ $seo['og_type'] }}"/>
  <meta property="og:title" content="{{ $seo['og_title'] }}"/>
  <meta property="og:description" content="{{ $seo['og_description'] }}"/>
  <meta property="og:url" content="{{ $seo['canonical'] }}"/>
  <meta property="og:locale" content="en_IN"/>
  <meta property="og:image" content="{{ $seo['og_image'] }}"/>
  <meta property="og:image:alt" content="{{ $seo['image_alt'] }}"/>
  @if(str_contains($seo['og_image'], '/assets/og/'))
    <meta property="og:image:type" content="image/jpeg"/>
    <meta property="og:image:width" content="1200"/>
    <meta property="og:image:height" content="630"/>
  @endif
  @if($seo['published_time'])
    <meta property="article:published_time" content="{{ $seo['published_time'] }}"/>
    @if($seo['modified_time'])<meta property="article:modified_time" content="{{ $seo['modified_time'] }}"/>@endif
    @if($seo['author'])<meta property="article:author" content="{{ $seo['author'] }}"/>@endif
  @endif

  <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}"/>
  <meta name="twitter:card" content="{{ $seo['twitter_card'] }}"/>
  <meta name="twitter:title" content="{{ $seo['og_title'] }}"/>
  <meta name="twitter:description" content="{{ $seo['og_description'] }}"/>
  <meta name="twitter:image" content="{{ $seo['og_image'] }}"/>
  <meta name="twitter:image:alt" content="{{ $seo['image_alt'] }}"/>
  @if(filled($seo['twitter_site']))
    <meta name="twitter:site" content="{{ $seo['twitter_site'] }}"/>
  @endif

  @if(filled(setting('seo_google_verification')))
    <meta name="google-site-verification" content="{{ setting('seo_google_verification') }}"/>
  @endif
  @if(filled(setting('seo_bing_verification')))
    <meta name="msvalidate.01" content="{{ setting('seo_bing_verification') }}"/>
  @endif

  <script type="application/ld+json">{!! \App\Support\Seo::graph($seo) !!}</script>
  @if(filled($seo['schema']))
    <script type="application/ld+json">{!! $seo['schema'] !!}</script>
  @endif

 @if(filled(setting('site_favicon')))
  <link rel="icon" href="{{ $favicon }}">
  @else
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/favicon.png') }}?v=3">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32x32.png') }}?v=3">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16x16.png') }}?v=3">
  <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}?v=3">
  @endif
  <link rel="alternate" type="application/rss+xml" title="{{ $brand }} Blog" href="{{ route('blog.feed') }}"/>

  <style>@view-transition{navigation:auto}</style>
  <meta name="theme-color" content="#0f1b36"/>
  <link rel="preload" href="{{ asset('fonts/archivo-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
  {{-- Theme + motion flags are set before first paint. If the script bundle
       never arrives, "js" is removed again so nothing can stay hidden. --}}
  <script>(function(d){try{d.dataset.theme=localStorage.getItem('theme')==='dark'?'dark':'light';}catch(e){d.dataset.theme='light';}
    if(!matchMedia('(prefers-reduced-motion: reduce)').matches){d.classList.add('js');setTimeout(function(){if(!window.__rmmReady)d.classList.remove('js');},4000);}})(document.documentElement);</script>

  @vite(['resources/css/site.css', 'resources/js/site.js'])
  @stack('page_css')

  @if(filled(setting('seo_head_scripts')))
    {!! setting('seo_head_scripts') !!}
  @endif

  @if(filled(setting('analytics_ga4_id')))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('analytics_ga4_id') }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ setting('analytics_ga4_id') }}');
    </script>
  @endif
  @if(filled(setting('analytics_gtm_id')))
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s);j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ setting('analytics_gtm_id') }}');</script>
  @endif
  @if(filled(setting('analytics_pixel_id')))
    <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ setting('analytics_pixel_id') }}');fbq('track','PageView');</script>
  @endif
</head>
<body class="@yield('body_class')">
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="scroll-progress" aria-hidden="true"></div>

  @if($showLoader ?? false)
    @include('partials.loader')
  @endif

  @include('partials.navbar')

  <main id="main">
    @yield('content')
  </main>

  @include('partials.footer')

  <div class="floaters">
    <button type="button" class="floater" id="music-toggle" data-music aria-label="Play background music" aria-pressed="false"><x-icon name="volume-x" class="icon icon--off" /><x-icon name="volume-2" class="icon icon--on" /></button>
    <a class="floater floater--wa" href="{{ setting('social_whatsapp', 'https://wa.me/917042344523') }}" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><x-icon name="whatsapp" size="26" /></a>
    <button type="button" class="floater floater--top" id="back-to-top" aria-label="Back to top"><svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="22" pathLength="1"/></svg><x-icon name="arrow-up" /></button>
  </div>
  <audio id="bg-audio" loop preload="none" src="{{ asset('assets/videoplayback.m4a') }}"></audio>
  <div class="cursor-tag" aria-hidden="true"><span></span></div>

  @stack('page_js')

  @if(filled(setting('seo_body_scripts')))
    {!! setting('seo_body_scripts') !!}
  @endif
</body>
</html>
