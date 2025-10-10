
@extends('User.master')
@section('content')

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url('assets/img/banners.jpg');">
      <div class="container position-relative">
       <h1>Destination Details</h1>
<p>Explore the breathtaking beauty of Pakistan — from the snow-capped peaks of Hunza and Skardu to the serene lakes of Naran and Azad Kashmir. Discover ancient history in Lahore and Mohenjo-Daro, relax on the golden beaches of Gwadar and Ormara, and experience the vibrant culture, warm hospitality, and natural wonders that make Pakistan a truly unforgettable destination.</p>

        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('index')}}">Home</a></li>
            <li class="current">Destination Details</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Travel Destination Details Section -->
    <section id="travel-destination-details" class="travel-destination-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        


        

 <!-- Attractions Section -->
<section class="attractions-section py-5" data-aos="fade-up" data-aos-delay="300">
  <div class="container">
    <div class="section-header text-center mb-5">
      <h2>Must-Visit Attractions</h2>
      <p>Discover the natural beauty, culture, and history of Pakistan</p>
    </div>

    <div class="row gy-4">

      <!-- Hunza Valley -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/hunza image.jpg" alt="Hunza Valley" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Hunza Valley</h4>
            <p>Known as the ‘Heaven on Earth’, Hunza is famous for snow-capped peaks, apricot blossoms, forts, and hospitality.</p>
          </div>
        </div>
      </div>

      <!-- Skardu -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Skardu.jpg" alt="Skardu" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Skardu</h4>
            <p>Gateway to the Karakoram mountains, surrounded by serene lakes, valleys, and some of the world’s highest peaks.</p>
          </div>
        </div>
      </div>

      <!-- Fairy Meadows -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Fairy Medows.avif" alt="Fairy Meadows" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Fairy Meadows</h4>
            <p>A magical meadow at the base of Nanga Parbat, offering breathtaking trekking and camping experiences.</p>
          </div>
        </div>
      </div>

      <!-- Lahore Fort -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/lahore.jpg" alt="Lahore Fort" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Lahore Fort</h4>
            <p>A UNESCO World Heritage Site showcasing Mughal architecture, history, and cultural richness.</p>
          </div>
        </div>
      </div>

      <!-- Badshahi Mosque -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Badshahi Mosque.avif" alt="Badshahi Mosque" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Badshahi Mosque</h4>
            <p>One of the largest mosques in the world, built in 1673, reflecting Mughal grandeur and artistry.</p>
          </div>
        </div>
      </div>

      <!-- Mohenjo-Daro -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Mohenjo dar iamge.jpg" alt="Mohenjo-Daro" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Mohenjo-Daro</h4>
            <p>Ancient Indus Valley Civilization ruins, one of the earliest urban centers in human history.</p>
          </div>
        </div>
      </div>

      <!-- Gwadar -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Gwadars.jpeg" alt="Gwadar" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Gwadar</h4>
            <p>A beautiful port city on the Arabian Sea, famous for pristine beaches and turquoise waters.</p>
          </div>
        </div>
      </div>

      <!-- Ormara Beach -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Oceans.jpeg" alt="Ormara Beach" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Ormara Beach</h4>
            <p>A hidden gem along the Makran Coast, offering peaceful sandy beaches and stunning sunsets.</p>
          </div>
        </div>
      </div>

      <!-- Thar Desert -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/thar desert.jpg" alt="Thar Desert" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Thar Desert</h4>
            <p>A vast desert in Sindh, known for sand dunes, vibrant culture, festivals, and traditional Thari lifestyle.</p>
          </div>
        </div>
      </div>

      <!-- Saif-ul-Muluk Lake -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Saif-ul-Muluk Lake.jpg" alt="Saif-ul-Muluk Lake" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Saif-ul-Muluk Lake</h4>
            <p>A fairy-tale alpine lake in Naran, known for its crystal-clear waters and surrounding peaks.</p>
          </div>
        </div>
      </div>

      <!-- Attabad Lake -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Attabad Lake.jpeg" alt="Attabad Lake" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Attabad Lake</h4>
            <p>Formed after a landslide in Hunza, this turquoise-blue lake is now a major tourist attraction.</p>
          </div>
        </div>
      </div>

      <!-- Sheosar Lake -->
      <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="attraction-item shadow-lg rounded-3 overflow-hidden">
          <img src="assets/img/Sheosar Lake.jpeg" alt="Sheosar Lake" class="img-fluid w-100">
          <div class="attraction-content p-3">
            <h4>Sheosar Lake</h4>
            <p>Located in Deosai National Park, surrounded by one of the world’s highest plateaus with views of Nanga Parbat.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<!-- Bus Travel Section -->
<div class="tours-section" data-aos="fade-up" data-aos-delay="400">
  <div class="section-header">
    <h2>Available Bus Routes &amp; Travel Options</h2>
    <p>Book comfortable and affordable bus journeys across Pakistan</p>
  </div>
  <div class="row gy-4">

    <!-- Lahore to Islamabad -->
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
      <div class="tour-card">
        <div class="tour-image">
          <img src="assets/img/lahore bus.jpg" alt="Lahore to Islamabad" class="img-fluid">
          <div class="tour-price">
            <span>$15</span>
          </div>
        </div>
        <div class="tour-content">
          <div class="tour-meta">
            <span class="duration"><i class="bi bi-clock"></i> 4.5 hours</span>
            <span class="rating"><i class="bi bi-star-fill"></i> 4.7</span>
          </div>
          <h4>Lahore → Islamabad</h4>
          <p>Daily luxury bus service between Lahore and Islamabad with Wi-Fi, A/C, and comfortable seating.</p>
          <a href="{{route('book')}}" class="btn-tour">Book Now</a>
        </div>
      </div>
    </div>

    <!-- Karachi to Multan -->
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
      <div class="tour-card">
        <div class="tour-image">
          <img src="assets/img/Karachi _ Multan.jpg" alt="Karachi to Multan" class="img-fluid">
          <div class="tour-price">
            <span>$25</span>
          </div>
        </div>
        <div class="tour-content">
          <div class="tour-meta">
            <span class="duration"><i class="bi bi-clock"></i> 10 hours</span>
            <span class="rating"><i class="bi bi-star-fill"></i> 4.8</span>
          </div>
          <h4>Karachi → Multan</h4>
          <p>Enjoy a smooth ride from Karachi to Multan with onboard refreshments and entertainment system.</p>
          <a href="{{route('book')}}" class="btn-tour">Book Now</a>
        </div>
      </div>
    </div>

    <!-- Faisalabad to Peshawar -->
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
      <div class="tour-card">
        <div class="tour-image">
          <img src="assets/img/Faisalabad _Peshawar.jpeg" alt="Faisalabad to Peshawar" class="img-fluid">
          <div class="tour-price">
            <span>$20</span>
          </div>
        </div>
        <div class="tour-content">
          <div class="tour-meta">
            <span class="duration"><i class="bi bi-clock"></i> 7 hours</span>
            <span class="rating"><i class="bi bi-star-fill"></i> 4.6</span>
          </div>
          <h4>Faisalabad → Peshawar</h4>
          <p>Comfortable and safe travel from Faisalabad to Peshawar with extra luggage allowance.</p>
          <a href="{{route('book')}}" class="btn-tour">Book Now</a>
        </div>
      </div>
    </div>

  </div>
</div>


     <!-- Interactive Map Section -->
<div class="map-section" data-aos="fade-up" data-aos-delay="500">

<div class="map-section" data-aos="fade-up" data-aos-delay="500">
  <div class="section-header">
    <h2>Explore Pakistan by Bus</h2>
    <p>Interactive map showing major cities and available bus terminals</p>
  </div>
  <div class="map-container">
    <div class="map-embed">
      <!-- Google Map of Pakistan -->
    <iframe 
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d27218.21030787925!2d74.3192341!3d31.5080348!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391905b215a85d1f%3A0x89e5c5f23f4b4c36!2sKalma%20Chowk!5e0!3m2!1sen!2s!4v1699999999999!5m2!1sen!2s" 
  width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy" 
  referrerpolicy="no-referrer-when-downgrade">
</iframe>

    </div>
    <div class="map-points">
      <!-- Punjab -->
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Lahore - Kalma Chowk Bus Terminal</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Multan - Vehari Chowk Terminal</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Faisalabad - Abdullahpur Bus Stand</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Rawalpindi - Pirwadhai Bus Terminal</span>
      </div>

      <!-- Sindh -->
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Karachi - Sohrab Goth Bus Terminal</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Hyderabad - Hala Naka Bus Stand</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Sukkur - Minara Road Terminal</span>
      </div>

      <!-- KPK -->
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Peshawar - Saddar Bus Stand</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Abbottabad - General Bus Stand (GTS)</span>
      </div>

      <!-- Balochistan -->
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Quetta - Hazar Ganji Bus Terminal</span>
      </div>

      <!-- Gilgit Baltistan -->
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Gilgit - NATCO Bus Terminal</span>
      </div>
      <div class="point-item">
        <i class="bi bi-geo-alt-fill"></i>
        <span>Skardu - NATCO Bus Stand</span>
      </div>
    </div>
  </div>
</div>

</div>


        <!-- Practical Information Section -->
        <div class="practical-info" data-aos="fade-up" data-aos-delay="600">
  <div class="section-header">
    <h2>Essential Travel Information</h2>
    <p>Everything you need to know before exploring Pakistan</p>
  </div>
  <div class="row gy-4">

    <!-- Best Time to Visit -->
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
      <div class="info-item">
        <div class="info-icon">
          <i class="bi bi-calendar-event"></i>
        </div>
        <h4>Best Time to Visit</h4>
        <p>Spring (March–May) and Autumn (September–November) are ideal for pleasant weather. Summer is perfect for the Northern Areas.</p>
      </div>
    </div>

    <!-- Weather & Climate -->
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
      <div class="info-item">
        <div class="info-icon">
          <i class="bi bi-thermometer-sun"></i>
        </div>
        <h4>Weather &amp; Climate</h4>
        <p>Hot summers in the south, mild in the north. Winters are cold in mountains with heavy snowfall, while plains remain cool.</p>
      </div>
    </div>

    <!-- Currency & Language -->
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
      <div class="info-item">
        <div class="info-icon">
          <i class="bi bi-currency-dollar"></i>
        </div>
        <h4>Currency &amp; Language</h4>
        <p>Pakistani Rupee (PKR) is the official currency. Urdu is the national language, while English is widely understood in cities.</p>
      </div>
    </div>

    <!-- Visa Requirements -->
    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
      <div class="info-item">
        <div class="info-icon">
          <i class="bi bi-passport"></i>
        </div>
        <h4>Visa Requirements</h4>
        <p>Most travelers need a tourist visa. Pakistan offers an e-Visa system for many countries. Check eligibility before traveling.</p>
      </div>
    </div>
  </div>

  <!-- Travel Tips -->
  <div class="travel-tips" data-aos="fade-up" data-aos-delay="500">
    <h3>Local Tips &amp; Cultural Insights</h3>
    <div class="row">
      <div class="col-md-6">
        <ul class="tips-list">
          <li><i class="bi bi-check-circle"></i> Dress modestly, especially in rural and religious areas</li>
          <li><i class="bi bi-check-circle"></i> Carry cash as card facilities may be limited in remote regions</li>
          <li><i class="bi bi-check-circle"></i> Use local transport like jeeps in Northern Areas for mountain travel</li>
        </ul>
      </div>
      <div class="col-md-6">
        <ul class="tips-list">
          <li><i class="bi bi-check-circle"></i> Try traditional foods: biryani, chapli kebab, and Hunza apricot dishes</li>
          <li><i class="bi bi-check-circle"></i> Learn basic Urdu phrases — locals appreciate it</li>
          <li><i class="bi bi-check-circle"></i> Respect prayer times and local customs</li>
        </ul>
      </div>
    </div>
  </div>
</div>


        <!-- Photo Gallery Section -->
        <div class="gallery-section" data-aos="fade-up" data-aos-delay="700">
          <div class="section-header">
            <h2>Gallery</h2>
            <p>Immerse yourself in the beauty of Santorini</p>
          </div>
          <div class="gallery-slider swiper init-swiper">
            <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 600,
                "autoplay": {
                  "delay": 4000
                },
                "slidesPerView": 1,
                "breakpoints": {
                  "768": {
                    "slidesPerView": 2
                  },
                  "992": {
                    "slidesPerView": 3
                  }
                },
                "pagination": {
                  "el": ".swiper-pagination",
                  "type": "bullets",
                  "clickable": true
                }
              }
            </script>
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="gallery-item">
                  <img src="assets/img/travel/misc-5.webp" alt="Santorini View" class="img-fluid">
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <img src="assets/img/travel/misc-12.webp" alt="Santorini Architecture" class="img-fluid">
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <img src="assets/img/travel/misc-8.webp" alt="Santorini Sunset" class="img-fluid">
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <img src="assets/img/travel/misc-15.webp" alt="Santorini Beach" class="img-fluid">
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <img src="assets/img/travel/misc-3.webp" alt="Santorini Culture" class="img-fluid">
                </div>
              </div>
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>

        <!-- Call to Action Section -->
       <div class="cta-section" data-aos="fade-up" data-aos-delay="800">
  <div class="row">
    <div class="col-lg-8 mx-auto text-center">
      <h2>Ready to Explore Pakistan?</h2>
      <p>From the breathtaking mountains of Hunza and Skardu to the cultural heritage of Lahore and Multan, let us design your perfect journey across Pakistan.</p>
      <div class="cta-buttons">
        <a href="{{route('contact')}}" class="btn btn-primary">Plan Your Trip with Us</a>
        <a href="{{route('tours')}}" class="btn btn-outline">Discover All Tours</a>
      </div>
    </div>
  </div>
</div>


      </div>

    </section><!-- /Travel Destination Details Section -->

  </main>

  @endsection