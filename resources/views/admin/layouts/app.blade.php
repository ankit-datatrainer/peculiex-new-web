@php
    $brand = setting('site_name', 'Rank Metric Media');
    $user = auth()->user();
    $unreadLeads = \App\Models\Contact::unread()->count();
    $is = fn (string ...$r) => request()->routeIs(...$r);

    // [label, icon, route, active, badge, submenu[[label, route, current]]]; null draws a separator
    $menu = [
        ['Dashboard', 'dashboard', 'admin.dashboard', $is('admin.dashboard'), null, []],
        null,
        ['Posts', 'push_pin', 'admin.posts.index', $is('admin.posts.*', 'admin.categories.*'), null, [
            ['All posts', 'admin.posts.index', $is('admin.posts.index', 'admin.posts.edit')],
            ['Add new', 'admin.posts.create', $is('admin.posts.create')],
            ['Categories', 'admin.categories.index', $is('admin.categories.*')],
        ]],
        ['SEO', 'travel_explore', 'admin.seo.index', $is('admin.seo.*'), null, [
            ['SEO manager', 'admin.seo.index', $is('admin.seo.index', 'admin.seo.edit')],
            ['Global SEO', 'admin.seo.globals', $is('admin.seo.globals')],
        ]],
        ['Leads', 'inbox', 'admin.contacts.index', $is('admin.contacts.*'), $unreadLeads ?: null, []],
        ['Subscribers', 'mail', 'admin.subscribers.index', $is('admin.subscribers.*'), null, []],
        null,
        ['Team', 'group', 'admin.users.index', $is('admin.users.*', 'admin.profile'), null, [
            ['All members', 'admin.users.index', $is('admin.users.index', 'admin.users.edit')],
            ['Add member', 'admin.users.create', $is('admin.users.create')],
            ['Your profile', 'admin.profile', $is('admin.profile')],
        ]],
        ['Settings', 'settings', 'admin.settings.index', $is('admin.settings.*'), null, []],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Dashboard') · {{ $brand }} Admin</title>
  <link rel="icon" href="{{ upload_url(setting('site_favicon'), asset('assets/favicon.png')) }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">
  <script>
    (function (d) {
      var dark = false, fold = false;
      try { dark = localStorage.getItem('admin-theme') === 'dark'; fold = localStorage.getItem('admin-fold') === '1'; } catch (e) {}
      d.classList.add(dark ? 'admin-dark' : 'admin-light');
      if (fold) d.classList.add('side-folded');
      d.setAttribute('data-theme', dark ? 'dark' : 'light');
    })(document.documentElement);
  </script>
  @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
  <script>document.body.classList.toggle('admin-light', document.documentElement.classList.contains('admin-light'));</script>

  {{-- ===================== ADMIN BAR ===================== --}}
  <div class="adminbar">
    <div class="adminbar__item adminbar__burger"><button type="button" data-sidebar-toggle aria-label="Toggle menu" aria-expanded="false"><span class="material-symbols-outlined">menu</span></button></div>
    <div class="adminbar__item">
      <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-mark id="bar-mark" /><span class="adminbar__hide">{{ $brand }}</span></a>
      <div class="adminbar__menu">
        <a href="{{ route('home') }}" target="_blank" rel="noopener">Visit website</a>
        <a href="{{ route('blog.index') }}" target="_blank" rel="noopener">View blog</a>
        <a href="{{ route('sitemap') }}" target="_blank" rel="noopener">View sitemap</a>
      </div>
    </div>
    <div class="adminbar__item">
      <a href="{{ route('admin.contacts.index') }}" aria-label="{{ $unreadLeads }} unread leads"><span class="material-symbols-outlined">inbox</span><span class="adminbar__count">{{ $unreadLeads }}</span></a>
    </div>
    <div class="adminbar__item">
      <a href="{{ route('admin.posts.create') }}"><span class="material-symbols-outlined">add</span><span class="adminbar__hide">New</span></a>
      <div class="adminbar__menu">
        <a href="{{ route('admin.posts.create') }}">Post</a>
        <a href="{{ route('admin.categories.create') }}">Category</a>
        <a href="{{ route('admin.users.create') }}">Team member</a>
      </div>
    </div>
    <div class="adminbar__spacer"></div>
    <div class="adminbar__item"><button type="button" data-theme-toggle aria-label="Switch theme"><span data-theme-icon class="material-symbols-outlined">dark_mode</span></button></div>
    <div class="adminbar__item">
      <a href="{{ route('admin.profile') }}"><span class="adminbar__hide">Howdy, {{ $user?->name }}</span>
        <span class="avatar">@if($user?->avatar_url)<img src="{{ $user->avatar_url }}" alt="">@else{{ $user?->initials }}@endif</span></a>
      <div class="adminbar__menu adminbar__menu--right">
        <a href="{{ route('admin.profile') }}"><span class="material-symbols-outlined">person</span>Edit profile</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button><span class="material-symbols-outlined">logout</span>Log out</button></form>
      </div>
    </div>
  </div>

  {{-- ===================== SIDE MENU ===================== --}}
  <aside class="side" data-sidebar>
    <nav class="side__scroll" aria-label="Admin">
      @foreach($menu as $item)
        @if($item === null)<div class="side__sep"></div>@continue @endif
        @php [$label, $icon, $route, $active, $badge, $sub] = $item; @endphp
        <div @class(['side__item', 'is-active' => $active])>
          <a href="{{ route($route) }}" class="side__link" @if($active && ! $sub) aria-current="page" @endif>
            <span class="material-symbols-outlined">{{ $icon }}</span><span class="side__label">{{ $label }}</span>
            @if($badge)<span class="adminbar__count">{{ $badge }}</span>@endif
          </a>
          @if($sub)
            <div class="side__sub"><b>{{ $label }}</b>
              @foreach($sub as [$l, $r, $current])<a href="{{ route($r) }}" @class(['is-current' => $current]) @if($current) aria-current="page" @endif>{{ $l }}</a>@endforeach
            </div>
          @endif
        </div>
      @endforeach
    </nav>
    <button type="button" class="side__fold" data-sidebar-fold><span class="material-symbols-outlined">keyboard_double_arrow_left</span><span class="side__label">Collapse menu</span></button>
  </aside>
  <div class="side__backdrop" data-sidebar-backdrop></div>

  {{-- ===================== CONTENT ===================== --}}
  <div class="wrap">
    <header class="wrap__head">
      <h1>@yield('title', 'Dashboard')</h1>
      <div class="flex flex-wrap items-center gap-2">@yield('actions')</div>
      @hasSection('subtitle')<p>@yield('subtitle')</p>@endif
    </header>

    <div class="px-[clamp(16px,2.4vw,32px)] pt-4 empty:hidden">
      @php
          // Explicit class strings: Tailwind's scanner cannot see interpolated names.
          $flashTones = [
              'success' => ['wrap' => 'border-l-emerald-500', 'icon' => 'text-emerald-500', 'glyph' => 'check_circle'],
              'warning' => ['wrap' => 'border-l-amber-500',   'icon' => 'text-amber-500',   'glyph' => 'warning'],
              'error'   => ['wrap' => 'border-l-red-500',     'icon' => 'text-red-500',     'glyph' => 'error'],
          ];
      @endphp
      @foreach($flashTones as $key => $tone)
        @if(session($key))
          <div data-flash role="status" class="panel mb-3 flex items-center gap-3 border-l-4 px-4 py-3 {{ $tone['wrap'] }}">
            <span class="material-symbols-outlined text-[21px] {{ $tone['icon'] }}">{{ $tone['glyph'] }}</span>
            <p class="flex-1 text-[14.5px] font-medium text-white">{{ session($key) }}</p>
            <button data-flash-close class="text-ink-400" aria-label="Dismiss"><span class="material-symbols-outlined text-[19px]">close</span></button>
          </div>
        @endif
      @endforeach
      @if($errors->any())
        <div role="alert" class="panel mb-3 flex items-start gap-3 border-l-4 border-l-red-500 px-4 py-3">
          <span class="material-symbols-outlined text-[21px] text-red-500">error</span>
          <div class="flex-1"><p class="text-[14.5px] font-semibold text-white">Please fix the following:</p>
            <ul class="mt-1 list-disc pl-4 text-[13.5px] text-ink-300">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        </div>
      @endif
    </div>

    <main class="wrap__main">@yield('content')</main>
    <footer class="wrap__foot"><span>&copy; {{ date('Y') }} {{ $brand }}</span><span>Laravel {{ app()->version() }} · PHP {{ PHP_VERSION }}</span></footer>
  </div>

  <dialog class="confirm" data-confirm-dialog aria-labelledby="confirm-title">
    <form method="dialog"><h2 id="confirm-title">Are you sure?</h2><p></p><div><button value="no">Cancel</button><button value="yes">Yes, continue</button></div></form>
  </dialog>
  @stack('scripts')
</body>
</html>
