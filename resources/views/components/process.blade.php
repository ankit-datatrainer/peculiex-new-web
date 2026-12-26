@props(['eyebrow' => 'Our method', 'title' => 'Our', 'accent' => 'Methodology', 'lead' => 'A rigorous approach to digital innovation, ensuring every pixel serves a strategic purpose.'])
<section class="section process">
  <div class="container">
    <x-section-head :eyebrow="$eyebrow" :title="$title" :accent="$accent" :lead="$lead" align="center" />
    <div class="process__stage" data-process>
      <svg class="process__path" viewBox="0 0 1200 120" preserveAspectRatio="none" fill="none" aria-hidden="true">
        <path class="process__rail" d="M0 60H180L220 24H380L420 60H580L620 96H780L820 60H980L1020 24H1100L1200 24"/>
        <path class="process__draw" pathLength="1" d="M0 60H180L220 24H380L420 60H580L620 96H780L820 60H980L1020 24H1100L1200 24"/>
      </svg>
      <ol class="process__steps">
        @foreach(\App\Support\SiteContent::process() as $i => $step)
          <li class="process-card">
            <b aria-hidden="true">0{{ $i + 1 }}</b>
            <span class="chip-icon"><x-icon :name="$step['icon']" size="26" /></span>
            <h3>{{ $step['title'] }}</h3>
            <p>{{ $step['text'] }}</p>
          </li>
        @endforeach
      </ol>
    </div>
  </div>
</section>
