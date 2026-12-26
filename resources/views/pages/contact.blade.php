@extends('layouts.site')
@php
  $email = setting('contact_email', 'support@rankmetricmedia.com'); $phone = setting('contact_phone', '+91 70423 44523');
@endphp
@section('content')
<x-page-hero badge="Get in touch" title="Let's Build Bold" accent="Together" :image="opt('services/performance.webp')"
  lead="Send us a message below or email us directly. Let's create something remarkable." :ticks="['Explore', 'Learn', 'Grow']">
  <a href="#enquiry" class="btn btn--primary btn--lg" data-magnetic>Start a Project <x-icon name="arrow-right" /></a>
  <a href="mailto:{{ $email }}" class="btn btn--light btn--lg" data-magnetic><x-icon name="mail" size="18" />{{ $email }}</a>
</x-page-hero>

<section class="section section--contact">
  <div class="container">
    <div class="contact-cards" data-stagger>
      <a href="mailto:{{ $email }}"><span class="chip-icon"><x-icon name="mail" size="24" /></span><b>Email us</b><span>{{ $email }}</span></a>
      @if(filled($phone))<a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}"><span class="chip-icon"><x-icon name="phone" size="24" /></span><b>Call us</b><span>{{ $phone }}</span></a>@endif
      <a href="{{ setting('social_whatsapp', 'https://wa.me/917042344523') }}" target="_blank" rel="noopener noreferrer"><span class="chip-icon"><x-icon name="whatsapp" size="24" /></span><b>Chat on WhatsApp</b><span>{{ setting('contact_location', 'Based in Delhi, India, Asia') }}</span></a>
    </div>

    <div class="contact-panel" id="enquiry">
      <div class="contact-panel__form">
        <p class="eyebrow">Project enquiry</p>
        <h2 class="section-title section-title--sm" data-split>{{ setting('contact_form_heading', 'Tell us what you are building.') }}</h2>
        <p class="copy">{{ setting('contact_form_sub', 'Share a few details and the right strategist will reply within one business day.') }}</p>

        <form action="{{ route('contact.store') }}#enquiry" method="POST" class="form" data-form>
          @csrf
          @if(session('success'))<p class="form-alert form-alert--ok" role="status"><x-icon name="circle-check" />{{ session('success') }}</p>@endif
          @if($errors->any())<p class="form-alert" role="alert"><x-icon name="x" />Please check the highlighted fields and try again.</p>@endif
          <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          @foreach([['name','Name','text','name','Your name',true],['email','Email','email','email','you@company.com',true],['phone','Phone','tel','tel','+91 ...',false],['company','Company','text','organization','Brand / Org',false]] as [$n,$l,$t,$ac,$ph,$req])
            <div class="field">
              <label for="cf-{{ $n }}">{{ $l }}@if($req) <span>*</span>@endif</label>
              <input id="cf-{{ $n }}" type="{{ $t }}" name="{{ $n }}" value="{{ old($n) }}" autocomplete="{{ $ac }}" placeholder="{{ $ph }}" @if($req) required @endif @error($n) aria-invalid="true" aria-describedby="err-{{ $n }}" @enderror>
              @error($n)<em id="err-{{ $n }}">{{ $message }}</em>@enderror
            </div>
          @endforeach
          <div class="field">
            <label for="cf-service">What do you need?</label>
            <select id="cf-service" name="service"><option value="">Select a service</option>
              @foreach(['Performance Marketing','SEO','Influencer Marketing','Branding','Web Development','App Development','Graphic Design','Video Editing','Social Media Management','Something else'] as $o)<option @selected(old('service') === $o)>{{ $o }}</option>@endforeach
            </select>
          </div>
          <div class="field">
            <label for="cf-budget">Budget range</label>
            <select id="cf-budget" name="budget"><option value="">Select a range</option>
              @foreach(['Under ₹1L','₹1L – ₹5L','₹5L – ₹15L','₹15L – ₹50L','₹50L+'] as $o)<option @selected(old('budget') === $o)>{{ $o }}</option>@endforeach
            </select>
          </div>
          <div class="field field--full">
            <label for="cf-message">Project details</label>
            <textarea id="cf-message" name="message" rows="5" placeholder="Goals, timeline, current challenges…">{{ old('message') }}</textarea>
            @error('message')<em>{{ $message }}</em>@enderror
          </div>
          <button type="submit" class="btn btn--primary btn--lg field--full"><span>Send enquiry</span> <x-icon name="send" size="18" /></button>
        </form>
      </div>
      <div class="contact-panel__side on-navy">
        <x-circuit /><x-mark />
        <h3>What happens next</h3>
        <ol>@foreach(\App\Support\SiteContent::process() as $i => $p)<li><b>{{ $i + 1 }}</b><div><strong>{{ $p['title'] }}</strong><p>{{ $p['text'] }}</p></div></li>@endforeach</ol>
      </div>
    </div>
  </div>
</section>
<x-logo-strip />
@endsection
