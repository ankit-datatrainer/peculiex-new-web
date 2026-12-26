<div class="newsletter on-navy" id="newsletter">
  <x-circuit />
  <div>
    <h2>{{ setting('newsletter_heading', 'Marketing intelligence, monthly.') }}</h2>
    <p>{{ setting('newsletter_lead', 'One email a month with the campaigns, creative and data worth stealing. No noise, unsubscribe anytime.') }}</p>
  </div>
  <form action="{{ route('subscribe') }}" method="POST">
    @csrf
    <label class="sr-only" for="nl-email">Email address</label>
    <input id="nl-email" type="email" name="email" required placeholder="you@company.com" value="{{ old('email') }}">
    <button type="submit" class="btn btn--primary">Subscribe</button>
    @if(session('subscribed'))<p class="form-note form-note--ok" role="status">{{ session('subscribed') }}</p>@endif
    @error('email')<p class="form-note" role="alert">{{ $message }}</p>@enderror
  </form>
</div>
