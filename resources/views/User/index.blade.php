@extends('User.master')
@section('content')

  <main class="main">

    <!-- Travel Hero Section -->
    <section id="travel-hero" class="travel-hero section ">

      <div class="hero-background">
       
        <video autoplay="" muted="" loop="">
          <source src="assets/img/Home videos.mp4" type="video/mp4">
        </video>
        <div class="hero-overlay"></div>
      </div>

     <div class="container position-relative">
  <div class="row align-items-center">
    <div class="col-lg-12">
      <div class="hero-text" data-aos="fade-up" data-aos-delay="100">
        <h1 class="hero-title">Explore the Beauty of Pakistan</h1>
        <p class="hero-subtitle text-center text-white">
          From the snow-capped peaks of Hunza and Skardu to the golden sands of Gwadar, 
          Pakistan offers breathtaking landscapes, rich history, and vibrant cultures. 
          Plan your perfect journey and discover hidden gems across the country.
        </p>
        <div class="hero-buttons">
          <a href="{{route('D.details')}}" class="btn btn-primary me-3">Start Exploring</a>
          <a href="{{route('tours')}}" class="btn btn-outline">Browse Tours</a>
        </div>
      </div>
    </div>
  </div>
</div>


          
        </div>
      </div>

    </section><!-- /Travel Hero Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="why-us section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

      <!-- About Us Content -->
<div class="row align-items-center mb-5">
  <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
    <div class="content">
      <h3>Discover Pakistan with Us</h3>
      <p>From the snow-capped peaks of Hunza and Skardu to the historic wonders of Mohenjo-Daro and Lahore Fort, Pakistan is a land of breathtaking beauty and rich culture. Our mission is to make your journey memorable by connecting you with the hidden gems of this country.</p>
      <p>Whether you’re looking for adventure in the northern valleys, relaxation on the golden beaches of Gwadar, or cultural experiences in Punjab and Sindh, we are here to guide you every step of the way.</p>
      <div class="stats-row">
        <div class="stat-item">
          <span data-purecounter-start="0" data-purecounter-end="5000" data-purecounter-duration="2" class="purecounter">0</span>
          <div class="stat-label">Happy Travelers</div>
        </div>
        <div class="stat-item">
          <span data-purecounter-start="0" data-purecounter-end="30" data-purecounter-duration="2" class="purecounter">0</span>
          <div class="stat-label">Destinations Covered</div>
        </div>
        <div class="stat-item">
          <span data-purecounter-start="0" data-purecounter-end="10" data-purecounter-duration="2" class="purecounter">0</span>
          <div class="stat-label">Years Experience</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
    <div class="about-image">
      <img src="assets/img/top image.jpg" alt="Pakistan Travel Experience" class="img-fluid rounded-4">
      <div class="experience-badge">
        <div class="experience-number">10+</div>
        <div class="experience-text">Years of Excellence</div>
      </div>
    </div>
  </div>
</div>
<!-- End About Us Content -->

     <!-- Why Choose Us -->
<div class="why-choose-section">
  <div class="row justify-content-center">
    <div class="col-lg-8 text-center mb-5" data-aos="fade-up" data-aos-delay="100">
      <h3>Why Travel with Us in Pakistan?</h3>
      <p>We bring you authentic travel experiences, guided by locals who know Pakistan’s hidden gems, ensuring comfort, safety, and unforgettable memories.</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="bi bi-people-fill"></i>
        </div>
        <h4>Local Expertise</h4>
        <p>Our guides are locals from Hunza, Skardu, Lahore, and beyond—bringing you real stories, culture, and traditions.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="250">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="bi bi-shield-check"></i>
        </div>
        <h4>Safe & Comfortable</h4>
        <p>From mountain treks to city tours, your safety and comfort are our top priority with trusted transport and lodging.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="bi bi-cash"></i>
        </div>
        <h4>Affordable Packages</h4>
        <p>We offer competitive prices for families, students, and adventurers—so you can explore more for less.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="350">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="bi bi-headset"></i>
        </div>
        <h4>24/7 Assistance</h4>
        <p>Whether you’re in the valleys of Gilgit or the deserts of Cholistan, our team is just a call away—day or night.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="bi bi-geo-alt-fill"></i>
        </div>
        <h4>Wide Range of Tours</h4>
        <p>From cultural city tours in Lahore and Karachi to adventure trips in Skardu, Swat, and Fairy Meadows—we cover it all.</p>
      </div>
    </div>

    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="450">
      <div class="feature-card">
        <div class="feature-icon">
          <i class="bi bi-star-fill"></i>
        </div>
        <h4>Memorable Experiences</h4>
        <p>Our travelers don’t just visit—they create stories, memories, and friendships that last a lifetime.</p>
      </div>
    </div>
  </div><!-- End Features Grid -->
</div><!-- End Why Choose Us -->


      </div>

    </section><!-- /Why Us Section -->

<section id="featured-destinations" class="featured-destinations section">    
  <div class="container section-title" data-aos="fade-up">
    <h2>Featured Destinations</h2>
    <div><span>Explore Our</span> <span class="description-title">Top Pakistani Tours</span></div>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row">

      <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="featured-destination">
          <div class="destination-overlay">
            <img src="assets/img/hunza image.jpg" alt="Hunza Valley" class="img-fluid">
            <div class="destination-info">
              <span class="destination-tag">Most Popular</span>
              <h3>Hunza Valley</h3>
              <p class="location"><i class="bi bi-geo-alt-fill"></i> Gilgit-Baltistan</p>
              <p class="description">Snow-capped mountains, turquoise lakes, and warm hospitality make Hunza a must-visit destination.</p>
              <div class="destination-meta">
                <div class="tours-count">
                  <i class="bi bi-collection"></i>
                  <span>15 Packages</span>
                </div>
                <div class="rating">
                  <i class="bi bi-star-fill"></i>
                  <span>4.9 (523)</span>
                </div>
              </div>
              <div class="price-info">
                <span class="starting-from">Starting from</span>
                <span class="amount">PKR 45,000</span>
              </div>
              <a href="{{route('D.details')}}" class="explore-btn">
                <span>Explore Now</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="row g-3">

          <div class="col-12" data-aos="fade-left" data-aos-delay="300">
            <div class="compact-destination">
              <div class="destination-image">
                <img src="assets/img/skuree.jpg" alt="Skardu" class="img-fluid">
                <div class="badge-offer">Best Value</div>
              </div>
              <div class="destination-details">
                <h4>Skardu</h4>
                <p class="location"><i class="bi bi-geo-alt"></i> Gilgit-Baltistan</p>
                <p class="brief">Gateway to K2 and breathtaking lakes like Shangrila, Satpara, and Sheosar.</p>
                <div class="stats-row">
                  <span class="tour-count"><i class="bi bi-calendar-check"></i> 12 Tours</span>
                  <span class="rating"><i class="bi bi-star-fill"></i> 4.8</span>
                  <span class="price">from PKR 55,000</span>
                </div>
                <a href="{{route('D.details')}}" class="quick-link">View Details <i class="bi bi-chevron-right"></i></a>
              </div>
            </div>
          </div>

          <div class="col-12" data-aos="fade-left" data-aos-delay="400">
            <div class="compact-destination">
              <div class="destination-image">
                <img src="assets\img\murree hill.jpg" alt="Murree Hills" class="img-fluid">
              </div>
              <div class="destination-details">
                <h4>Murree Hills</h4>
                <p class="location"><i class="bi bi-geo-alt"></i> Punjab</p>
                <p class="brief">The queen of hills – lush green valleys, snow in winters, and a perfect weekend getaway.</p>
                <div class="stats-row">
                  <span class="tour-count"><i class="bi bi-calendar-check"></i> 8 Tours</span>
                  <span class="rating"><i class="bi bi-star-fill"></i> 4.7</span>
                  <span class="price">from PKR 20,000</span>
                </div>
                <a href="{{route('D.details')}}" class="quick-link">View Details <i class="bi bi-chevron-right"></i></a>
              </div>
            </div>
          </div>

          <div class="col-12" data-aos="fade-left" data-aos-delay="500">
            <div class="compact-destination">
              <div class="destination-image">
                <img src="assets\img\Fairy Medows.avif" alt="Fairy Meadows" class="img-fluid">
                <div class="badge-offer limited">Limited Spots</div>
              </div>
              <div class="destination-details">
                <h4>Fairy Meadows</h4>
                <p class="location"><i class="bi bi-geo-alt"></i> Nanga Parbat Base Camp</p>
                <p class="brief">One of the most beautiful places on earth, offering stunning views of Nanga Parbat.</p>
                <div class="stats-row">
                  <span class="tour-count"><i class="bi bi-calendar-check"></i> 6 Treks</span>
                  <span class="rating"><i class="bi bi-star-fill"></i> 4.9</span>
                  <span class="price">from PKR 60,000</span>
                </div>
                <a href="{{route('D.details')}}" class="quick-link">View Details <i class="bi bi-chevron-right"></i></a>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</section>

<!-- Featured Tours Section -->
<section id="featured-tours" class="featured-tours section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Featured Tours</h2>
    <div><span>Explore Our</span> <span class="description-title">Pakistani Tours</span></div>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">
      <!-- Hunza Valley -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/hunza image.jpg" alt="Hunza Valley Tour" class="img-fluid" loading="lazy">
            <div class="tour-badge">Top Rated</div>
            <div class="tour-price">PKR 120,000</div>
          </div>
          <div class="tour-content">
            <h4>Hunza Valley Escape</h4>
            <div class="tour-meta">
              <span class="duration"><i class="bi bi-clock"></i> 7 Days</span>
              <span class="group-size"><i class="bi bi-people"></i> Max 10</span>
            </div>
            <p>Discover the breathtaking mountains, crystal-clear rivers, and warm hospitality of Hunza. Perfect for nature lovers and adventurers.</p>
            <div class="tour-highlights">
              <span>Karimabad</span>
              <span>Attabad Lake</span>
              <span>Eagle’s Nest</span>
            </div>
            <div class="tour-action">
              <a href="{{route('book')}}" class="btn-book">Book Now</a>
              <div class="tour-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-half"></i>
                <span>4.8 (130)</span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End Tour Item -->

      <!-- Skardu -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/skuree.jpg" alt="Skardu Adventure" class="img-fluid" loading="lazy">
            <div class="tour-badge limited">Only 5 Spots!</div>
            <div class="tour-price">PKR 150,000</div>
          </div>
          <div class="tour-content">
            <h4>Skardu Adventure</h4>
            <div class="tour-meta">
              <span class="duration"><i class="bi bi-clock"></i> 8 Days</span>
              <span class="group-size"><i class="bi bi-people"></i> Max 12</span>
            </div>
            <p>Explore the majestic landscapes of Skardu, from the mesmerizing Shangrila Lake to the rugged beauty of Deosai Plains.</p>
            <div class="tour-highlights">
              <span>Shangrila Lake</span>
              <span>Deosai Plains</span>
              <span>Shigar Fort</span>
            </div>
            <div class="tour-action">
              <a href="{{route('book')}}" class="btn-book">Book Now</a>
              <div class="tour-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star"></i>
                <span>4.7 (95)</span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End Tour Item -->

      <!-- Fairy Meadows -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Fairy Medows.avif" alt="Fairy Meadows Trek" class="img-fluid" loading="lazy">
            <div class="tour-badge new">Newly Added</div>
            <div class="tour-price">PKR 95,000</div>
          </div>
          <div class="tour-content">
            <h4>Fairy Meadows Trek</h4>
            <div class="tour-meta">
              <span class="duration"><i class="bi bi-clock"></i> 6 Days</span>
              <span class="group-size"><i class="bi bi-people"></i> Max 8</span>
            </div>
            <p>Experience one of the world’s most beautiful trekking destinations with a front-row view of Nanga Parbat, the 9th highest peak.</p>
            <div class="tour-highlights">
              <span>Nanga Parbat Base</span>
              <span>Tato Village</span>
              <span>Fairy Meadows</span>
            </div>
            <div class="tour-action">
              <a href="{{route('book')}}" class="btn-book">Book Now</a>
              <div class="tour-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <span>5.0 (80)</span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End Tour Item -->

      <!-- Gwadar & Makran Coast -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Gwadar.jpg" alt="Gwadar Beach Tour" class="img-fluid" loading="lazy">
            <div class="tour-badge">Popular Choice</div>
            <div class="tour-price">PKR 85,000</div>
          </div>
          <div class="tour-content">
            <h4>Gwadar Coastal Escape</h4>
            <div class="tour-meta">
              <span class="duration"><i class="bi bi-clock"></i> 5 Days</span>
              <span class="group-size"><i class="bi bi-people"></i> Max 15</span>
            </div>
            <p>Relax at the golden beaches of Gwadar and explore the stunning Makran Coastal Highway with its unique rock formations.</p>
            <div class="tour-highlights">
              <span>Hammerhead</span>
              <span>Ormara</span>
              <span>Astola Island</span>
            </div>
            <div class="tour-action">
              <a href="{{route('book')}}" class="btn-book">Book Now</a>
              <div class="tour-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-half"></i>
                <span>4.6 (70)</span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End Tour Item -->

      <!-- Swat Valley -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Swat valley.png" alt="Swat Valley Tour" class="img-fluid" loading="lazy">
            <div class="tour-badge cultural">Cultural & Scenic</div>
            <div class="tour-price">PKR 110,000</div>
          </div>
          <div class="tour-content">
            <h4>Swat Valley Serenity</h4>
            <div class="tour-meta">
              <span class="duration"><i class="bi bi-clock"></i> 6 Days</span>
              <span class="group-size"><i class="bi bi-people"></i> Max 12</span>
            </div>
            <p>Known as the ‘Switzerland of the East’, Swat offers green valleys, Buddhist heritage, and snowy peaks all in one place.</p>
            <div class="tour-highlights">
              <span>Malam Jabba</span>
              <span>Kalam Valley</span>
              <span>Mingora</span>
            </div>
            <div class="tour-action">
              <a href="{{route('book')}}" class="btn-book">Book Now</a>
              <div class="tour-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star"></i>
                <span>4.7 (90)</span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End Tour Item -->

      <!-- Lahore & Islamabad -->
      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/lahore.jpg" alt="Lahore & Islamabad City Tour" class="img-fluid" loading="lazy">
            <div class="tour-badge adventure">City & Heritage</div>
            <div class="tour-price">PKR 60,000</div>
          </div>
          <div class="tour-content">
            <h4>Lahore & Islamabad Heritage Tour</h4>
            <div class="tour-meta">
              <span class="duration"><i class="bi bi-clock"></i> 4 Days</span>
              <span class="group-size"><i class="bi bi-people"></i> Max 20</span>
            </div>
            <p>From the historical Lahore Fort to the modern Faisal Mosque in Islamabad, this tour captures the essence of Pakistan’s rich culture.</p>
            <div class="tour-highlights">
              <span>Lahore Fort</span>
              <span>Badshahi Mosque</span>
              <span>Faisal Mosque</span>
            </div>
            <div class="tour-action">
              <a href="{{route('book')}}" class="btn-book">Book Now</a>
              <div class="tour-rating">
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                <i class="bi bi-star-fill"></i>
                <span>4.9 (150)</span>
              </div>
            </div>
          </div>
        </div>
      </div><!-- End Tour Item -->

    </div>

    <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="500">
      <a href="tours.html" class="btn-view-all">View All Tours</a>
    </div>

  </div>

</section><!-- /Featured Tours Section -->

<!-- Testimonials Home Section -->
<section id="testimonials-home" class="testimonials-home section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Testimonials</h2>
    <div><span>What Our Customers</span> <span class="description-title">Are Saying</span></div>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": "auto",
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "breakpoints": {
            "320": {
              "slidesPerView": 1,
              "spaceBetween": 40
            },
            "1200": {
              "slidesPerView": 3,
              "spaceBetween": 1
            }
          }
        }
      </script>

      <div class="swiper-wrapper">
        @foreach($testimonials as $testimonial)
        <div class="swiper-slide">
          <div class="testimonial-item">
            <p>
              <i class="bi bi-quote quote-icon-left"></i>
              <span>{{ $testimonial->message }}</span>
              <i class="bi bi-quote quote-icon-right"></i>
            </p>
            <img src="{{ asset($testimonial->image ?? 'img/defultimages.png') }}" class="testimonial-img" alt="{{ $testimonial->name }}">
            <h3>{{ $testimonial->name }}</h3>
            <h4>{{ $testimonial->role ?? 'Customer' }}</h4>
          </div>
        </div><!-- End testimonial item -->
        @endforeach
      </div>

      <div class="swiper-pagination"></div>
    </div>

  </div>

</section><!-- /Testimonials Home Section -->
 

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="hero-content" data-aos="zoom-in" data-aos-delay="200">
          <div class="content-wrapper">
            <div class="badge-wrapper">
              <span class="promo-badge">Limited Time Offer</span>
            </div>
            <h2>Discover Your Next Adventure</h2>
            <p>Unlock incredible destinations with our specially curated travel packages. From exotic beaches to mountain peaks, your perfect getaway awaits.</p>

            <div class="action-section">
              <div class="main-actions">
                <a href="{{route('D.details')}}" class="btn btn-explore">
                  <i class="bi bi-compass"></i>
                  Explore Now
                </a>
                <a href="{{route('book')}}" class="btn btn-deals">
                  <i class="bi bi-percent"></i>
                  View Deals
                </a>
              </div>

              <div class="quick-contact">
                <span class="contact-label">Need help choosing?</span>
                <a href="tel:+1555123456" class="contact-link">
                  <i class="bi bi-telephone"></i>
                  Call +1 (555) 123-456
                </a>
              </div>
            </div>
          </div>

          <div class="visual-element">
            <img src="assets/img/travel/showcase-3.webp" alt="Travel Adventure" class="hero-image" loading="lazy">
            <div class="image-overlay">
              <div class="stat-item">
                <span class="stat-number">500+</span>
                <span class="stat-label">Destinations</span>
              </div>
              <div class="stat-item">
                <span class="stat-number">10K+</span>
                <span class="stat-label">Happy Travelers</span>
              </div>
            </div>
          </div>
        </div>

        <div class="newsletter-section" data-aos="fade-up" data-aos-delay="300">
          <div class="newsletter-card">
            <div class="newsletter-content">
              <div class="newsletter-icon">
                <i class="bi bi-envelope-heart"></i>
              </div>
              <div class="newsletter-text">
                <h3>Stay in the Loop</h3>
                <p>Get exclusive travel deals and destination guides delivered to your inbox</p>
              </div>
            </div>

            <form class="php-email-form newsletter-form" action="forms/newsletter.php" method="post">
              <div class="form-wrapper">
                <input type="email" name="email" class="email-input" placeholder="Your email address" required="">
                <button type="submit" class="subscribe-btn">
                  <i class="bi bi-arrow-right"></i>
                </button>
              </div>

              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Welcome aboard! Check your email for exclusive offers.</div>

              <div class="trust-indicators">
                <i class="bi bi-lock"></i>
                <span>We protect your privacy. Unsubscribe anytime.</span>
              </div>
            </form>
          </div>
        </div>

        <div class="benefits-showcase" data-aos="fade-up" data-aos-delay="400">
          <div class="benefits-header">
            <h3>Why Choose Our Adventures</h3>
            <p>Experience the difference with our premium travel services</p>
          </div>

          <div class="benefits-grid">
            <div class="benefit-card" data-aos="flip-left" data-aos-delay="450">
              <div class="benefit-visual">
                <div class="benefit-icon-wrap">
                  <i class="bi bi-geo-alt"></i>
                </div>
                <div class="benefit-pattern"></div>
              </div>
              <div class="benefit-content">
                <h4>Handpicked Destinations</h4>
                <p>Every location is carefully selected by our travel experts for authentic experiences</p>
              </div>
            </div>

            <div class="benefit-card" data-aos="flip-left" data-aos-delay="500">
              <div class="benefit-visual">
                <div class="benefit-icon-wrap">
                  <i class="bi bi-award"></i>
                </div>
                <div class="benefit-pattern"></div>
              </div>
              <div class="benefit-content">
                <h4>Award-Winning Service</h4>
                <p>Recognized for excellence with 5-star ratings and industry awards</p>
              </div>
            </div>

            <div class="benefit-card" data-aos="flip-left" data-aos-delay="550">
              <div class="benefit-visual">
                <div class="benefit-icon-wrap">
                  <i class="bi bi-heart"></i>
                </div>
                <div class="benefit-pattern"></div>
              </div>
              <div class="benefit-content">
                <h4>Personalized Care</h4>
                <p>Tailored itineraries designed around your preferences and travel style</p>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Call To Action Section -->

  </main>
@endsection
 