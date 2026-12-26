@php
    $brand = setting('site_name', 'Rank Metric Media');
    $logo = upload_url(setting('site_logo'));
    $email = setting('contact_email', 'support@rankmetricmedia.com');
    $phone = setting('contact_phone', '+91 70423 44523');
    $wa = setting('social_whatsapp', 'https://wa.me/917042344523');
@endphp
<footer class="footer on-navy">
  <div class="footer__beam" aria-hidden="true"></div>
  <x-circuit />
  <div class="container">
    <div class="footer__cta">
      <h2 data-split="chars">{{ setting('footer_heading', "Let's Talk") }}</h2>
      <a href="mailto:{{ $email }}" class="footer__mail">{{ $email }}</a>
    </div>

    <div class="footer__grid">
      <div>
        <a href="{{ route('home') }}" class="brand brand--light" aria-label="{{ $brand }} home">
          @if($logo)<img src="{{ $logo }}" alt="{{ $brand }}">@else<x-mark id="foot-mark" /><span class="brand__name">{{ $brand }}</span>@endif
        </a>
        <p>{{ setting('footer_blurb', 'We help brands stand out through powerful design, strategy and storytelling.') }}</p>
        <p class="status"><i></i>Available for new projects</p>
      </div>
      <div>
        <h3>Quick Links</h3>
        <ul>
          @foreach([['Home', route('home')], ['About Us', route('about')], ['Services', route('services')], ['Influencer Marketing', route('influencer')], ['Our Work', route('work')], ['Blog & Insights', route('blog.index')], ['Contact', route('contact')]] as [$l, $u])
            <li><a href="{{ $u }}"><x-icon name="chevron-right" size="14" />{{ $l }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h3>Our Services</h3>
        <ul>
          @foreach([['SEO & Organic Growth', 'case.seo'], ['Performance Marketing', 'case.performance'], ['Web Development', 'case.web'], ['Brand Identity & Strategy', 'case.branding'], ['App Development', 'case.app'], ['Graphic Design', 'case.graphic'], ['Video & Motion Production', 'case.video'], ['Social Media Management', 'case.social']] as [$l, $r])
            <li><a href="{{ route($r) }}"><x-icon name="chevron-right" size="14" />{{ $l }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h3>Get In Touch</h3>
        <ul class="footer__contact">
          <li><x-icon name="map-pin" size="17" /><span>{{ setting('contact_address') ? setting('contact_address').', ' : '' }}{{ setting('contact_location', 'Based in Delhi, India, Asia') }}</span></li>
          @if(filled($phone))<li><x-icon name="phone" size="17" /><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>@endif
          <li><x-icon name="mail" size="17" /><a href="mailto:{{ $email }}">{{ $email }}</a></li>
        </ul>
        <div class="btn-row">
          <a href="{{ route('contact') }}" class="btn btn--primary">Get in Touch <x-icon name="arrow-right" size="18" /></a>
          <a href="{{ $wa }}" target="_blank" rel="noopener noreferrer" class="btn btn--glass"><x-icon name="whatsapp" size="18" />WhatsApp</a>
        </div>
      </div>
    </div>

    <div class="footer__bottom">
      <p>&copy; {{ date('Y') }} {{ $brand }}. All rights reserved.</p>
      <p>{{ setting('footer_tagline', 'Built with Passion') }}</p>
    </div>
  </div>
</footer>
