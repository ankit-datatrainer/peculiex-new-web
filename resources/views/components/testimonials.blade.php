@php $items = \App\Support\SiteContent::testimonials(); @endphp
<section class="section reviews">
  <div class="container reviews__grid">
    <div>
      <p class="eyebrow" data-reveal="fade">Client stories</p>
      <h2 class="section-title" data-split>What Our <span class="accent">Customers Say</span></h2>
      <blockquote class="reviews__lead" data-reveal>“{{ \App\Support\SiteContent::leadTestimonial() }}”</blockquote>
    </div>
    <div class="slider" data-slider>
      <div class="slider__viewport" tabindex="0" aria-label="Customer testimonials">
        <div class="slider__track">
          @foreach($items as $item)
            <figure class="review-card">
              <div class="review-card__top"><span class="chip-icon"><x-icon name="quote" size="20" /></span><span>{{ $item['topic'] }}</span></div>
              <blockquote>{{ $item['text'] }}</blockquote>
              <figcaption><img src="{{ opt($item['photo']) }}" alt="{{ $item['name'] }}" width="46" height="46" loading="lazy">{{ $item['name'] }}</figcaption>
            </figure>
          @endforeach
        </div>
      </div>
      <div class="slider__nav">
        <div class="slider__dots" role="group" aria-label="Choose testimonial"></div>
        <button type="button" data-prev aria-label="Previous testimonial"><x-icon name="arrow-left" /></button>
        <button type="button" data-next aria-label="Next testimonial"><x-icon name="arrow-right" /></button>
      </div>
    </div>
  </div>
</section>
