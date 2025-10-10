

@extends('User.master')
@section('content')

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/banners.jpg);">
      <div class="container position-relative">
        <h1>Gallery</h1>
        <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="index.html">Home</a></li>
            <li class="current">Gallery</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Gallery Slider Section -->
    <section id="gallery-slider" class="gallery-slider section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="gallery-container">
          <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 800,
                "autoplay": {
                  "delay": 4000
                },
                "effect": "coverflow",
                "grabCursor": true,
                "centeredSlides": true,
                "slidesPerView": "auto",
                "coverflowEffect": {
                  "rotate": 50,
                  "stretch": 0,
                  "depth": 100,
                  "modifier": 1,
                  "slideShadows": true
                },
                "pagination": {
                  "el": ".swiper-pagination",
                  "type": "bullets",
                  "clickable": true
                },
                "navigation": {
                  "nextEl": ".swiper-button-next",
                  "prevEl": ".swiper-button-prev"
                },
                "breakpoints": {
                  "320": {
                    "slidesPerView": 1,
                    "spaceBetween": 10
                  },
                  "768": {
                    "slidesPerView": 2,
                    "spaceBetween": 20
                  },
                  "1024": {
                    "slidesPerView": 3,
                    "spaceBetween": 30
                  }
                }
              }
            </script>
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/murree hill.jpg">
                      <img src="assets/img/murree hill.jpg" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/Naleem valley.jpg">
                      <img src="assets/img/Naleem valley.jpg" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/lahore.jpg">
                      <img src="assets/img/lahore.jpg" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/Swat valley.png">
                      <img src="assets/img/Swat valley.png" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/Karachi & Gwadar Beaches.jpg">
                      <img src="assets/img/Karachi & Gwadar Beaches.jpg" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/beautiful image.png">
                      <img src="assets/img/beautiful image.png" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/high-mountain.jpg">
                      <img src="assets/img/high-mountain.jpg" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
              <div class="swiper-slide">
                <div class="gallery-item">
                  <div class="gallery-img">
                    <a class="glightbox" data-gallery="images-gallery" href="assets/img/Fairy Medows.avif">
                      <img src="assets/img/Fairy Medows.avif" class="img-fluid" alt="">
                      <div class="gallery-overlay">
                        <i class="bi bi-plus-circle"></i>
                      </div>
                    </a>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
          </div>
        </div>

      </div>

    </section><!-- /Gallery Slider Section -->

<!-- Gallery Section -->
<section id="gallery" class="gallery section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
      <ul class="gallery-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
        <li data-filter="*" class="filter-active">All</li>
        <li data-filter=".filter-nature">Nature</li>
        <li data-filter=".filter-architecture">Architecture</li>
        <li data-filter=".filter-people">People</li>
      </ul>

      <div class="row gallery-grid isotope-container" data-aos="fade-up" data-aos-delay="300">

        <!-- Nature -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-nature">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/hunza image.jpg" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Hunza Valley</h4>
              <p>Snow-capped peaks and lush valleys make Hunza a dream destination in northern Pakistan.</p>
              <div class="gallery-actions">
                <a href="assets/img/hunza image.jpg" title="Hunza Valley" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Architecture -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-architecture">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/Badshahi Mosque.avif" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Badshahi Mosque</h4>
              <p>An iconic Mughal-era masterpiece in Lahore, symbolizing grandeur and heritage.</p>
              <div class="gallery-actions">
                <a href="assets/img/Badshahi Mosque.avif" title="Badshahi Mosque" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- People -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-people">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/gallery/gallery-3.webp" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Local Culture</h4>
              <p>Warm smiles, vibrant markets, and the true spirit of Pakistani hospitality.</p>
              <div class="gallery-actions">
                <a href="assets/img/gallery/gallery-3.webp" title="Local Culture" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Nature -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-nature">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/Fairy Medows.avif" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Fairy Meadows</h4>
              <p>A breathtaking view of Nanga Parbat, one of the most scenic spots on Earth.</p>
              <div class="gallery-actions">
                <a href="assets/img/gallery/gallery-4.webp" title="Fairy Meadows" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Architecture -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-architecture">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/shah-jahan-mosque.jpg" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Shah Jahan Mosque</h4>
              <p>Famous for its 93 domes and exquisite tile work, located in Thatta, Sindh.</p>
              <div class="gallery-actions">
                <a href="assets/img/shah-jahan-mosque.jpg" title="Shah Jahan Mosque" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- People -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-people">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/Traditional Crafts.png" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Traditional Crafts</h4>
              <p>Handmade art, pottery, and embroidery showcasing centuries of skill and culture.</p>
              <div class="gallery-actions">
                <a href="assets/img/Traditional Crafts.png" title="Traditional Crafts" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Nature -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-nature">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/Oceans.jpeg" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Attabad Lake</h4>
              <p>Crystal blue waters surrounded by the majestic Karakoram mountains.</p>
              <div class="gallery-actions">
                <a href="assets/img/Oceans.jpeg" title="Attabad Lake" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

        <!-- Architecture -->
        <div class="col-xl-3 col-md-4 col-sm-6 gallery-item isotope-item filter-architecture">
          <div class="gallery-card">
            <div class="gallery-image">
              <img src="assets/img/Mohenjo dar iamge.jpg" class="img-fluid" alt="">
            </div>
            <div class="gallery-overlay">
              <h4>Mohenjo-Daro</h4>
              <p>One of the world’s earliest urban settlements, an Indus Valley Civilization site.</p>
              <div class="gallery-actions">
                <a href="assets/img/Mohenjo dar iamge.jpg" title="Mohenjo-Daro" class="glightbox"><i class="bi bi-eye"></i></a>
                <a href="gallery-details.html"><i class="bi bi-info-circle"></i></a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>

</section>
<!-- /Gallery Section -->


  </main>

  @endsection