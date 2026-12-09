@if($testimonials->isNotEmpty())
<section class="section testimonials-section">
    <div class="container">
        <div class="section-header">
            <span class="label">Community Voices</span>
            <h2>Words From Our Former Pupils &amp; Parents</h2>
        </div>
    </div>
    <div class="testimonials-marquee" aria-label="Scrolling testimonials from parents and former pupils">
        <div class="testimonials-track">
            @foreach($testimonials as $testimonial)
                <blockquote class="testimonial-card">
                    <p class="testimonial-card__quote">{{ $testimonial->content }}</p>
                    <footer class="testimonial-card__footer">
                        <div class="testimonial-card__author">{{ $testimonial->name }}</div>
                        @if($testimonial->role)
                            <div class="testimonial-card__role">{{ $testimonial->role }}</div>
                        @endif
                    </footer>
                </blockquote>
            @endforeach
            @foreach($testimonials as $testimonial)
                <blockquote class="testimonial-card" aria-hidden="true">
                    <p class="testimonial-card__quote">{{ $testimonial->content }}</p>
                    <footer class="testimonial-card__footer">
                        <div class="testimonial-card__author">{{ $testimonial->name }}</div>
                        @if($testimonial->role)
                            <div class="testimonial-card__role">{{ $testimonial->role }}</div>
                        @endif
                    </footer>
                </blockquote>
            @endforeach
        </div>
    </div>
</section>
@endif