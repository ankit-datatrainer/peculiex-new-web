@php $clients = \App\Support\SiteContent::projects(); @endphp
<section class="section trusted on-navy">
  <x-circuit />
  <div class="container trusted__grid">
    <div>
      <h2 class="section-title section-title--sm" data-split>Trusted by businesses from <span class="accent">various industries</span></h2>
      <p data-reveal>Learn why brands trust {{ setting('site_name', 'Rank Metric Media') }} to shape their identity and complete their customer journeys.</p>
      <a href="{{ route('work') }}" class="link-arrow link-arrow--light" data-reveal>Read success stories <x-icon name="arrow-right" size="17" /></a>
    </div>
    <div class="logo-rows">
      @foreach([array_slice($clients, 0, 5, true), array_slice($clients, 5, null, true)] as $r => $row)
        <div class="logo-row" data-marquee="{{ $r ? 'right' : 'left' }}">
          <div class="marquee__track">
            @for($i = 0; $i < 3; $i++)
              <ul @if($i) aria-hidden="true" @endif>
                @foreach($row as $slug => $client)
                  <li><a href="{{ route('work.show', $slug) }}" @if($i) tabindex="-1" @endif><img src="{{ opt($client['logo']) }}" alt="{{ $client['name'] }}" loading="lazy" width="150" height="75"></a></li>
                @endforeach
              </ul>
            @endfor
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
