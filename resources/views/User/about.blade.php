@extends('User.master')
@section('content')

  <main class="main">

    <div class="page-title dark-background" data-aos="fade" style="background-image: url('assets/img/banners.jpg');">
      <div class="container position-relative">
        <h1 class="hero-title">About Us</h1>
        <p class="hero-subtitle">Discover the beauty of Pakistan with Online Tour! From the snow-covered peaks of Hunza and Skardu to the cultural heritage of Lahore and Mohenjo-Daro, we design unforgettable journeys that let you experience Pakistan’s true essence – history, adventure, and hospitality.</p>
<li><a href="{{route('contact')}}">Contact</a></li>
                        

        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('index')}}">Home</a></li>
            <li class="current">About</li>
          </ol>
        </nav>
      </div>
    </div>

    <section id="travel-about" class="travel-about section">
      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-8 mx-auto text-center mb-5">
            <div class="intro-content" data-aos="fade-up" data-aos-delay="200">
              <h2>Redefining Tourism in Pakistan,<br>One Destination at a Time</h2>
              <p class="lead">We are passionate about showcasing Pakistan’s hidden gems – from valleys of Gilgit-Baltistan to the deserts of Sindh. Our mission is to create safe, memorable, and authentic travel experiences for both local and international explorers.</p>
            </div>
          </div>
        </div>

        <div class="row align-items-center mb-5">
          <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="300">
            <div class="hero-image">
              <img src="assets/img/travel/showcase-7.webp" class="img-fluid" alt="Pakistan Adventure">
              <div class="floating-stats">
                <div class="stat-item">
                  <span class="number">30+</span>
                  <span class="label">Destinations</span>
                </div>
                <div class="stat-item">
                  <span class="number">10K+</span>
                  <span class="label">Happy Travelers</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6 offset-lg-1" data-aos="slide-left" data-aos-delay="400">
            <div class="story-content">
              <div class="story-badge">
                <i class="bi bi-compass"></i>
                <span>Our Story</span>
              </div>
              <h3>Where Culture Meets Adventure</h3>
              <p>Founded with the dream of promoting Pakistan as a world-class travel destination, Online Tour has grown into a trusted name for guided tours, family trips, and adventure treks. From the Karakoram Highway to the Mughal landmarks of Lahore, we offer journeys filled with stories and experiences.</p>
              <p>We work closely with local communities and expert guides to ensure every trip supports Pakistan’s people, culture, and environment while giving travelers memories of a lifetime.</p>

              <div class="mission-box">
                <div class="mission-icon">
                  <i class="bi bi-globe-americas"></i>
                </div>
                <div class="mission-text">
                  <h4>Our Vision</h4>
                  <p>"To make Pakistan the top travel destination for adventure, history, and culture by offering safe, authentic, and sustainable journeys."</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-12">
            <div class="features-grid" data-aos="fade-up" data-aos-delay="200">
              <div class="section-header text-center mb-5">
                <h3>Why Travel With Us</h3>
                <p>Six reasons why travelers choose Online Tour in Pakistan</p>
              </div>

              <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                  <div class="feature-card">
                    <div class="feature-front">
                      <div class="feature-icon">
                        <i class="bi bi-people"></i>
                      </div>
                      <h4>Local Guides</h4>
                      <p>Authentic experiences with local experts</p>
                    </div>
                    <div class="feature-back">
                      <p>Our tours are led by passionate locals who know the culture, traditions, and hidden spots of Pakistan better than anyone.</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                  <div class="feature-card">
                    <div class="feature-front">
                      <div class="feature-icon">
                        <i class="bi bi-heart-pulse"></i>
                      </div>
                      <h4>Safe & Reliable</h4>
                      <p>Secure transport and travel support</p>
                    </div>
                    <div class="feature-back">
                      <p>Your safety is our priority with trusted drivers, well-maintained vehicles, and 24/7 on-ground support during your trip.</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                  <div class="feature-card">
                    <div class="feature-front">
                      <div class="feature-icon">
                        <i class="bi bi-recycle"></i>
                      </div>
                      <h4>Sustainable Tourism</h4>
                      <p>Supporting eco-friendly travel</p>
                    </div>
                    <div class="feature-back">
                      <p>We promote eco-friendly tours, community-based tourism, and respect for nature to preserve Pakistan’s beauty for generations.</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                  <div class="feature-card">
                    <div class="feature-front">
                      <div class="feature-icon">
                        <i class="bi bi-sliders"></i>
                      </div>
                      <h4>Custom Packages</h4>
                      <p>Tailored tours across Pakistan</p>
                    </div>
                    <div class="feature-back">
                      <p>From adventurous treks in Skardu to cultural tours in Lahore, we design packages based on your interests and budget.</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                  <div class="feature-card">
                    <div class="feature-front">
                      <div class="feature-icon">
                        <i class="bi bi-shield-check"></i>
                      </div>
                      <h4>Flexible Booking</h4>
                      <p>Easy and stress-free policies</p>
                    </div>
                    <div class="feature-back">
                      <p>We offer flexible booking, date changes, and cancellation policies to make your trip planning simple and stress-free.</p>
                    </div>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                  <div class="feature-card">
                    <div class="feature-front">
                      <div class="feature-icon">
                        <i class="bi bi-star"></i>
                      </div>
                      <h4>Unforgettable Memories</h4>
                      <p>Trips that last a lifetime</p>
                    </div>
                    <div class="feature-back">
                      <p>Our travelers return with stories, friendships, and memories that stay with them long after their journey through Pakistan ends.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-5">
          <div class="col-lg-12">
            <div class="journey-timeline" data-aos="fade-up" data-aos-delay="200">
              <div class="timeline-header text-center mb-5">
                <h3>Our Journey</h3>
                <p>Milestones in Pakistan tourism</p>
              </div>

              <div class="timeline-container">
                <div class="timeline-track"></div>

                <div class="timeline-milestone" data-aos="slide-right" data-aos-delay="300">
                  <div class="milestone-marker">
                    <span class="year">2015</span>
                  </div>
                  <div class="milestone-content">
                    <h4>Founded</h4>
                    <p>Started with small group tours to northern Pakistan, showcasing Hunza, Skardu, and Fairy Meadows.</p>
                  </div>
                </div>

                <div class="timeline-milestone" data-aos="slide-left" data-aos-delay="400">
                  <div class="milestone-marker">
                    <span class="year">2018</span>
                  </div>
                  <div class="milestone-content">
                    <h4>Expanding Horizons</h4>
                    <p>Introduced heritage and cultural tours in Lahore, Multan, Mohenjo-Daro, and Taxila.</p>
                  </div>
                </div>

                <div class="timeline-milestone" data-aos="slide-right" data-aos-delay="500">
                  <div class="milestone-marker">
                    <span class="year">2021</span>
                  </div>
                  <div class="milestone-content">
                    <h4>Adventure & Trekking</h4>
                    <p>Launched trekking expeditions to K2 Base Camp, Nanga Parbat, and Deosai Plains with expert local guides.</p>
                  </div>
                </div>

                <div class="timeline-milestone" data-aos="slide-left" data-aos-delay="600">
                  <div class="milestone-marker">
                    <span class="year">2024</span>
                  </div>
                  <div class="milestone-content">
                    <h4>Leading the Way</h4>
                    <p>Recognized as one of Pakistan’s top travel organizers, committed to safe, sustainable, and world-class tourism services.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="row mt-5">
          <div class="col-lg-12">
            <div class="cta-banner" data-aos="zoom-in" data-aos-delay="300">
              <div class="cta-overlay">
                <div class="cta-content">
                  <h3>Discover Pakistan with Us</h3>
                  <p>Join thousands of travelers who’ve explored the natural wonders, culture, and history of Pakistan with us.</p>
                  <div class="cta-buttons">
                    <a href="{{route('D.details')}}" class="btn btn-primary me-3">Explore Destinations</a>
                    <a href="{{route('contact')}}" class="btn btn-outline">Plan Your Trip</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

  </main>

@endsection
