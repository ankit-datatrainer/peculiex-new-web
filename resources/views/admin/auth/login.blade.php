@php $brand = setting('site_name', 'Rank Metric Media'); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Log in · {{ $brand }} Admin</title>
  <link rel="icon" href="{{ upload_url(setting('site_favicon'), asset('assets/favicon.png')) }}">
  @vite(['resources/css/admin.css'])
</head>
<body>
  <main class="login">
    <x-circuit />
    <a href="{{ route('home') }}" class="login__brand"><x-mark id="login-mark" />{{ $brand }}</a>
    <form method="POST" action="{{ route('admin.login.attempt') }}" class="login__card">
      @csrf
      <h1>Log in to the dashboard</h1>
      @if($errors->any())<p class="login__error" role="alert">{{ $errors->first() }}</p>@endif
      <label for="email" class="l">Email address</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
      <label for="password" class="l" style="margin-top:18px">Password</label>
      <div style="position:relative">
        <input id="password" name="password" type="password" required autocomplete="current-password" style="padding-right:50px">
        <button type="button" id="pw-toggle" aria-label="Show password" style="position:absolute;right:4px;top:4px;width:42px;height:42px;display:grid;place-items:center;cursor:pointer;color:#52607a"><x-icon name="eye" /></button>
      </div>
      <div class="login__row">
        <label><input type="checkbox" name="remember" value="1" class="check">Remember me</label>
        <button type="submit" class="btn-primary" style="padding:13px 26px">Log in</button>
      </div>
    </form>
    <a href="{{ route('home') }}" class="login__back">← Go to {{ $brand }}</a>
  </main>
  <script>
    document.getElementById('pw-toggle').addEventListener('click', function () {
      var i = document.getElementById('password'), show = i.type === 'password';
      i.type = show ? 'text' : 'password'; this.style.color = show ? '#dc4d0a' : '#52607a';
      this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  </script>
</body>
</html>
