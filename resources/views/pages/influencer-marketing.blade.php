@extends('layouts.site')
@php use App\Support\SiteContent; $talent = SiteContent::talent(); @endphp
@section('content')
<x-page-hero class="page-hero--faces" badge="Strategic powerhouse" title="Influencer Marketing" accent="Agency" :image="opt('services/influencer.webp')"
  lead="Top digital creators and verified stars represented and curated by Rank Metric Media.">
  <a href="{{ route('contact') }}" class="btn btn--primary btn--lg" data-magnetic>Hire Top Creators & Celebrities <x-icon name="arrow-right" /></a>
  <a href="#roster" class="btn btn--glass btn--lg" data-magnetic>View the Roster</a>
</x-page-hero>
<div class="tickers"><x-marquee tone="amber" :items="[['gem','Value'],['megaphone','Voice'],['eye','Vision'],['trending-up','Virality'],['badge-check','Credibility'],['banknote','11x ROI']]" /></div>

<section class="section">
  <div class="container">
    <x-section-head eyebrow="Conversion architecture" title="3-Stage" accent="Growth Funnel" align="center" />
    <div class="funnel" data-stagger>
      @foreach([
        ['shield-check', 'Creator Trust', 92, 0, '%', 'Consumer trust in genuine creator endorsements over faceless corporate ads. Human connection eliminates skepticism before product evaluation.'],
        ['trending-up', 'Native Virality', 3.8, 1, 'x', 'Higher organic engagement & scroll-stopping video retention inside feeds where audiences already spend their peak attention hours.'],
        ['rocket', 'Exponential ROI', 11, 0, 'x', 'Higher return on ad spend compared to traditional display banners. Earned media value compounds long after the campaign flight completes.'],
      ] as $i => [$icon, $t, $v, $d, $sfx, $text])
        <div class="funnel__card" data-stat>
          <p class="funnel__step"><span class="chip-icon"><x-icon :name="$icon" size="24" /></span>Step 0{{ $i + 1 }}</p>
          <p class="record__num"><span data-count="{{ $v }}" data-decimals="{{ $d }}">{{ $v }}</span>{{ $sfx }}</p>
          <h3>{{ $t }}</h3><p>{{ $text }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>

<section class="section roster on-navy" id="roster">
  <x-circuit />
  <div class="container"><x-section-head eyebrow="Represent roster" title="Faces You Know, Reach" accent="You Can Book" align="center" lead="Tap any profile to view their work." /></div>
  @foreach([['Influencers', 'Top creators', $talent['influencers'], 'left'], ['Celebrities', 'A-list talent', $talent['celebrities'], 'right']] as [$title, $tag, $people, $dir])
    <div class="container roster__title"><h3>{{ $title }}</h3><span>{{ $tag }}</span></div>
    <div class="faces faces--link" data-marquee="{{ $dir }}">
      <div class="marquee__track">
        @for($i = 0; $i < 2; $i++)
          <ul @if($i) aria-hidden="true" @endif>
            @foreach($people as [$name, $handle, $role, $img])
              <li><a href="https://www.instagram.com/{{ $handle }}/" target="_blank" rel="noopener noreferrer" @if($i) tabindex="-1" @endif>
                <img src="{{ opt('talent/'.$img.'.webp') }}" alt="{{ $i ? '' : $name }}" loading="lazy" width="230" height="280"><b>{{ $name }}</b><span>{{ $role }}</span><small><x-icon name="instagram" size="13" />{{ '@'.$handle }}</small></a></li>
            @endforeach
          </ul>
        @endfor
      </div>
    </div>
  @endforeach
  <div class="container roster__cta"><a href="{{ route('contact') }}" class="btn btn--primary btn--lg" data-magnetic>Hire Top Creators & Celebrities <x-icon name="arrow-right" /></a></div>
</section>

<section class="section">
  <div class="container">
    <x-section-head eyebrow="Strategic breakdown" title="Traditional Ads vs" accent="Rank Metric Media Campaigns" align="center" />
    <div class="versus">
      <div class="versus__col" data-reveal="left">
        <p class="versus__head"><span>Traditional Banner & Display</span><em><x-icon name="x" size="15" />Declining</em></p>
        @foreach([['ban','Ad-Blocker Friction Rate','42%+ Blocked'],['timer-off','Average User Attention Span','< 3 Sec Skip'],['banknote','Cost Per Acquisition Trend','+34% YoY Rise'],['history','Organic Viral Shelf-Life','0 Days']] as [$ic,$l,$v])
          <div><x-icon :name="$ic" size="20" /><span>{{ $l }}</span><b>{{ $v }}</b></div>
        @endforeach
      </div>
      <div class="versus__col versus__col--win on-navy" data-reveal="right">
        <p class="versus__head"><span>Rank Metric Media Creator Partnerships</span><em><x-icon name="check" size="15" />High Growth</em></p>
        @foreach([['sparkles','Native In-Feed Viewability','100% Native'],['share-2','Voluntary Watch & Share Rate','4.2x Higher'],['banknote','Earned Media Value Multiplier','11x ROI'],['infinity','Organic Reusable UGC Longevity','Permanent']] as [$ic,$l,$v])
          <div><x-icon :name="$ic" size="20" /><span>{{ $l }}</span><b>{{ $v }}</b></div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<section class="stats on-navy">
  <x-circuit />
  <div class="container"><h2 class="sr-only">Creator network in numbers</h2><dl class="stats__grid stats__grid--flush">
    @foreach([[50,'K+','Creators in Network','users'],[100,'+','Campaigns Delivered','megaphone'],[50,'M+','Audience Reached','eye'],[98,'%','Client Retention Rate','badge-check']] as [$v,$s,$l,$ic])
      <div class="stat" data-stat><x-icon :name="$ic" size="26" /><dd><span data-count="{{ $v }}">{{ $v }}</span><em>{{ $s }}</em></dd><dt>{{ $l }}</dt><i></i></div>
    @endforeach
  </dl></div>
</section>
<x-cta-band title="Launch Your Next Breakthrough Campaign" text="Ready to scale your brand?" label="Start A Conversation" />
@endsection
