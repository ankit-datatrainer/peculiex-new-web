@php
    $brand = setting('site_name', 'Rank Metric Media');
    $logo = upload_url(setting('site_logo'));
    $email = setting('contact_email', 'support@rankmetricmedia.com');
    $phone = setting('contact_phone', '+91 70423 44523');
    $location = setting('contact_location', 'Based in Delhi, India, Asia');
    $socials = array_filter([
        'instagram' => setting('social_instagram'), 'facebook' => setting('social_facebook'),
        'linkedin' => setting('social_linkedin'), 'youtube' => setting('social_youtube'),
        'twitter' => setting('social_twitter'), 'whatsapp' => setting('social_whatsapp', 'https://wa.me/917042344523'),
    ]);
    $navLinks = [
        ['Home', route('home'), request()->routeIs('home')],
        ['About', route('about'), request()->routeIs('about')],
        ['Services', route('services'), request()->routeIs('services', 'service.details', 'case.*')],
        ['Influencer Marketing', route('influencer'), request()->routeIs('influencer')],
        ['Work', route('work'), request()->routeIs('work', 'work.show')],
        ['Blog', route('blog.index'), request()->routeIs('blog.*')],
        ['Contact', route('contact'), request()->routeIs('contact')],
    ];
    $mega = \App\Support\SiteContent::megaMenu();
@endphp

<div class="topbar on-navy">
  <div class="container topbar__inner">
    <a href="mailto:{{ $email }}"><x-icon name="mail" size="15" />{{ $email }}</a>
    @if(filled($phone))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><x-icon name="phone" size="15" />{{ $phone }}</a>@endif
    <span class="topbar__loc"><x-icon name="map-pin" size="15" />{{ $location }}</span>
    <div class="topbar__right">
      @foreach($socials as $name => $url)
        <a class="round-link" href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $name === 'twitter' ? 'X' : ucfirst($name) }}"><x-icon :name="$name" size="14" /></a>
      @endforeach
      <button type="button" class="round-link" data-theme-toggle aria-label="Switch between light and dark theme"><x-icon name="moon" size="15" class="icon icon--moon" /><x-icon name="sun" size="15" class="icon icon--sun" /></button>
    </div>
  </div>
</div>

<header class="nav" id="navbar">
  <div class="container nav__inner">
    <a href="{{ route('home') }}" class="brand" aria-label="{{ $brand }} home">
      @if($logo)
        <img src="{{ $logo }}" alt="{{ $brand }}">
      @else
        <x-mark id="nav-mark" /><span class="brand__name">{{ $brand }}</span>
      @endif
    </a>

    <nav class="nav__links" aria-label="Main">
      @foreach($navLinks as [$label, $url, $active])
        @if($label === 'Services')
          <div class="has-mega">
            <a href="{{ $url }}" @class(['is-active' => $active]) aria-expanded="false" aria-controls="mega">{{ $label }}<x-icon name="chevron-down" size="15" /></a>
            <div class="mega" id="mega">
              @foreach($mega as $col)
                <div>
                  <p>{{ $col['title'] }}</p>
                  @foreach($col['links'] as [$l, $u])<a href="{{ $u }}"><x-icon name="chevron-right" size="14" />{{ $l }}</a>@endforeach
                </div>
              @endforeach
            </div>
          </div>
        @else
          <a href="{{ $url }}" @class(['is-active' => $active]) @if($active) aria-current="page" @endif>{{ $label }}</a>
        @endif
      @endforeach
    </nav>

    <a href="{{ route('contact') }}" class="btn btn--deep btn--pill nav__cta" data-magnetic>{{ setting('nav_cta_label', 'Talk') }} <x-icon name="message-circle" size="18" /></a>
    <button class="burger" id="menu-toggle" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu"><i></i><i></i><i></i></button>
  </div>
</header>

<div class="mobile-menu on-navy" id="mobile-menu" inert>
  <x-circuit />
  <nav aria-label="Mobile">
    @foreach($navLinks as [$label, $url, $active])
      @if($label === 'Services')
        <details>
          <summary>{{ $label }}<x-icon name="plus" size="22" /></summary>
          <a href="{{ $url }}">All services</a>
          @foreach($mega as $col)@foreach($col['links'] as [$l, $u])<a href="{{ $u }}">{{ $l }}</a>@endforeach @endforeach
        </details>
      @else
        <a href="{{ $url }}" @class(['is-active' => $active])>{{ $label }}</a>
      @endif
    @endforeach
  </nav>
  <div class="mobile-menu__foot">
    <a href="mailto:{{ $email }}">{{ $email }}</a>
    <button type="button" class="round-link" data-music aria-label="Play background music" aria-pressed="false"><x-icon name="volume-x" size="18" class="icon icon--off" /><x-icon name="volume-2" size="18" class="icon icon--on" /></button>
    <button type="button" class="round-link" data-theme-toggle aria-label="Switch between light and dark theme"><x-icon name="moon" size="16" class="icon icon--moon" /><x-icon name="sun" size="16" class="icon icon--sun" /></button>
  </div>
</div>
