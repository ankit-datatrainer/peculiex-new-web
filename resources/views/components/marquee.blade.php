@props(['items', 'direction' => 'left', 'tone' => 'amber'])
<div {{ $attributes->class(['marquee', 'marquee--'.$tone]) }} data-marquee="{{ $direction }}">
  <div class="marquee__track">
    @for($i = 0; $i < 4; $i++)
      <ul @if($i) aria-hidden="true" @endif>
        @foreach($items as [$icon, $label])<li><x-icon :name="$icon" size="21" />{{ $label }}</li>@endforeach
      </ul>
    @endfor
  </div>
</div>
