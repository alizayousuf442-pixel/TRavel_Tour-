
@extends('User.master')
@section('content')



  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/banners.jpg);">
      <div class="container position-relative">
        <h1>Tours</h1>
       
<p>Discover the best of Pakistan with our expertly curated tours! Enjoy breathtaking landscapes, rich cultural experiences, and seamless travel arrangements. Whether you want to explore the mountains, historical landmarks, or vibrant cities, our tours are designed to create unforgettable memories for every traveler.</p>

        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('index')}}">Home</a></li>
            <li class="current">Tours</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Travel Tours Section -->
    <section id="travel-tours" class="travel-tours section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-8 mx-auto text-center mb-5">
            <h2>Find Your Perfect Tour</h2>
            <p>Discover unforgettable travel experiences with our curated collection of tours. Explore by destination, travel style, or date to find the adventure that's perfect for you.</p>
          </div>
        </div>

        <!-- Tour Filters -->
       <div class="row mb-5" data-aos="fade-up" data-aos-delay="200">
  <div class="col-12">
    <div class="tour-filters">
      <div class="row">

        <!-- Destination -->
        <div class="col-lg-3 col-md-6 mb-3">
          <select class="form-select">
            <option value="">Select Destination</option>
            <option value="lahore">Lahore</option>
            <option value="karachi">Karachi</option>
            <option value="islamabad">Islamabad</option>
            <option value="murree">Murree</option>
            <option value="hunza">Hunza Valley</option>
            <option value="skardu">Skardu</option>
            <option value="gilgit">Gilgit</option>
            <option value="swat">Swat Valley</option>
            <option value="quetta">Quetta</option>
            <option value="multan">Multan</option>
          </select>
        </div>

        <!-- Tour Type -->
        <div class="col-lg-3 col-md-6 mb-3">
          <select class="form-select">
            <option value="">Tour Type</option>
            <option value="adventure">Adventure (Mountains / Hiking)</option>
            <option value="historical">Historical & Cultural</option>
            <option value="family">Family Tour</option>
            <option value="religious">Religious/Ziyarat</option>
            <option value="luxury">Luxury Tour</option>
            <option value="desert">Desert Safari (Cholistan/Thar)</option>
          </select>
        </div>

        <!-- Duration -->
        <div class="col-lg-3 col-md-6 mb-3">
          <select class="form-select">
            <option value="">Duration</option>
            <option value="1-2">1-2 Days (Weekend Trip)</option>
            <option value="3-5">3-5 Days</option>
            <option value="6-10">6-10 Days</option>
            <option value="10+">10+ Days (Long Tour)</option>
          </select>
        </div>

        <!-- Price Range -->
        <div class="col-lg-3 col-md-6 mb-3">
          <select class="form-select">
            <option value="">Price Range (PKR)</option>
            <option value="0-10000">PKR 0 - 10,000</option>
            <option value="10000-25000">PKR 10,000 - 25,000</option>
            <option value="25000-50000">PKR 25,000 - 50,000</option>
            <option value="50000+">PKR 50,000+</option>
          </select>
        </div>

      </div>
    </div>
  </div>
</div>


        <!-- Featured Tours Slider -->
      <div class="row mb-5" data-aos="fade-up" data-aos-delay="300">
  <div class="col-12">
    <h3 class="section-subtitle mb-4">Featured Tours</h3>
    <div class="featured-tours-slider swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": {
            "delay": 5000
          },
          "slidesPerView": 1,
          "spaceBetween": 30,
          "pagination": {
            "el": ".swiper-pagination",
            "type": "bullets",
            "clickable": true
          },
          "breakpoints": {
            "768": {
              "slidesPerView": 2
            },
            "1200": {
              "slidesPerView": 3
            }
          }
        }
      </script>
      <div class="swiper-wrapper">

        <!-- Hunza -->
        <div class="swiper-slide">
          <div class="featured-tour-card">
            <div class="tour-image">
              <img src="assets/img/hunza image.jpg" alt="Hunza Valley" class="img-fluid">
              <div class="tour-badge">Best Seller</div>
            </div>
            <div class="tour-content">
              <h4>Hunza Valley Escape</h4>
              <p>Explore Karimabad, Baltit Fort, and Eagle’s Nest with breathtaking mountain views.</p>
              <div class="tour-meta">
                <span class="duration"><i class="bi bi-clock"></i> 6 Days</span>
                <span class="price">From PKR 45,000</span>
              </div>
              <a href="{{route('toursdetails')}}" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Skardu -->
        <div class="swiper-slide">
          <div class="featured-tour-card">
            <div class="tour-image">
              <img src="assets/img/Skardu.jpg" alt="Skardu" class="img-fluid">
              <div class="tour-badge">Adventure</div>
            </div>
            <div class="tour-content">
              <h4>Skardu Adventure</h4>
              <p>Visit Shangrila Lake, Shigar Fort, and the mesmerizing Deosai National Park.</p>
              <div class="tour-meta">
                <span class="duration"><i class="bi bi-clock"></i> 7 Days</span>
                <span class="price">From PKR 55,000</span>
              </div>
              <a href="{{route('toursdetails')}}" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Swat -->
        <div class="swiper-slide">
          <div class="featured-tour-card">
            <div class="tour-image">
              <img src="assets/img/Swat Valley Tour.jpg" alt="Swat Valley" class="img-fluid">
              <div class="tour-badge">Family</div>
            </div>
            <div class="tour-content">
              <h4>Swat Valley Tour</h4>
              <p>Enjoy Malam Jabba ski resort, lush green meadows, and beautiful waterfalls.</p>
              <div class="tour-meta">
                <span class="duration"><i class="bi bi-clock"></i> 5 Days</span>
                <span class="price">From PKR 35,000</span>
              </div>
              <a href="{{route('toursdetails')}}" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Murree & Nathiagali -->
        <div class="swiper-slide">
          <div class="featured-tour-card">
            <div class="tour-image">
              <img src="assets/img/murree hill.jpg" alt="Murree" class="img-fluid">
              <div class="tour-badge">Popular</div>
            </div>
            <div class="tour-content">
              <h4>Murree & Nathiagali Hills</h4>
              <p>Relax in the queen of hills with pine forests, chairlifts, and scenic mountain drives.</p>
              <div class="tour-meta">
                <span class="duration"><i class="bi bi-clock"></i> 3 Days</span>
                <span class="price">From PKR 20,000</span>
              </div>
              <a href="{{route('toursdetails')}}" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Neelum Valley -->
        <div class="swiper-slide">
          <div class="featured-tour-card">
            <div class="tour-image">
              <img src="assets/img/Naleem valley.jpg" alt="Neelum Valley" class="img-fluid">
              <div class="tour-badge">Cultural</div>
            </div>
            <div class="tour-content">
              <h4>Neelum Valley Kashmir</h4>
              <p>Discover Keran, Sharda, and Arang Kel with rivers, forests, and Kashmiri culture.</p>
              <div class="tour-meta">
                <span class="duration"><i class="bi bi-clock"></i> 6 Days</span>
                <span class="price">From PKR 40,000</span>
              </div>
              <a href="{{route('toursdetails')}}" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

        <!-- Fairy Meadows -->
        <div class="swiper-slide">
          <div class="featured-tour-card">
            <div class="tour-image">
              <img src="assets/img/Fairy Medows.avif" alt="Fairy Meadows" class="img-fluid">
              <div class="tour-badge">Extreme</div>
            </div>
            <div class="tour-content">
              <h4>Fairy Meadows Trek</h4>
              <p>Hike to Nanga Parbat base camp and camp under the stars at Fairy Meadows.</p>
              <div class="tour-meta">
                <span class="duration"><i class="bi bi-clock"></i> 8 Days</span>
                <span class="price">From PKR 65,000</span>
              </div>
              <a href="{{route('toursdetails')}}" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>

      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>
</div>


        <!-- Tour Categories -->
      <div class="row mb-5" data-aos="fade-up" data-aos-delay="400">
  <div class="col-12">
    <h3 class="section-subtitle mb-4">Browse by Category</h3>
    <div class="row">
      
      <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi bi-mountain"></i>
          </div>
          <h5>Mountains</h5>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi bi-water"></i>
          </div>
          <h5>Rivers & Lakes</h5>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi bi-airplane"></i>
          </div>
          <h5>Air Tours</h5>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi bi-tree"></i>
          </div>
          <h5>Nature</h5>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi bi-train-front"></i>
          </div>
          <h5>Rail Journeys</h5>
        </div>
      </div>

      <div class="col-lg-2 col-md-4 col-6 mb-3">
        <div class="category-card">
          <div class="category-icon">
            <i class="bi bi-camera"></i>
          </div>
          <h5>Photography</h5>
        </div>
      </div>

    </div>
  </div>
</div>


        <!-- Special Offers -->
     <div class="row mb-5" data-aos="fade-up" data-aos-delay="500">
  <div class="col-12">
    <div class="special-offers">
      <h3 class="section-subtitle mb-4">Last-Minute Deals</h3>
      <div class="row">

        <!-- Hunza Valley Deal -->
        <div class="col-lg-6 mb-4">
          <div class="offer-banner">
            <div class="offer-content">
              <div class="discount-badge">20% OFF</div>
              <h4>Hunza Valley Escape</h4>
              <p>3-day tour with breathtaking views of mountains, lakes, and cultural heritage sites.</p>
              <span class="urgency">Only 5 seats left!</span>
              <a href="{{route('book')}}" class="btn btn-accent">Book Now</a>
            </div>
            <div class="offer-image">
              <img src="assets/img/hunza image.jpg" alt="Hunza Valley" class= "img-fluid">
            </div>
          </div>
        </div>

        <!-- Skardu Deal -->
        <div class="col-lg-6 mb-4">
          <div class="offer-banner">
            <div class="offer-content">
              <div class="discount-badge">15% OFF</div>
              <h4>Skardu Adventure</h4>
              <p>4-day journey covering Shangrila Lake, Deosai Plains, and mesmerizing mountain peaks.</p>
              <span class="urgency">Limited time offer!</span>
              <a href="{{route('book')}}" class="btn btn-accent">Book Now</a>
            </div>
            <div class="offer-image">
              <img src="assets/img/Skardu.jpg" alt="Skardu" class="img-fluid">
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>


        <!-- Tour Grid -->
   <div class="row" data-aos="fade-up" data-aos-delay="600">
  <div class="col-12">
    <h3 class="section-subtitle mb-4">All Tours</h3>
    <div class="row">

      <!-- Hunza Valley -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/hunza image.jpg" alt="Hunza Valley" class="img-fluid">
            <div class="tour-price">PKR 55,000</div>
          </div>
          <div class="tour-content">
            <h4>Hunza Valley Tour</h4>
            <p>Experience breathtaking views of Rakaposhi, Attabad Lake, and local culture in Hunza.</p>
            <div class="tour-details">
              <span><i class="bi bi-clock"></i> 5 Days</span>
              <span><i class="bi bi-star-fill"></i> 4.9 (210 reviews)</span>
            </div>
            <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">View Tour</a>
          </div>
        </div>
      </div>

      <!-- Skardu -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Skardu.jpg" alt="Skardu" class="img-fluid">
            <div class="tour-price">PKR 68,000</div>
          </div>
          <div class="tour-content">
            <h4>Skardu Adventure</h4>
            <p>Discover Shangrila Lake, Deosai National Park, and mesmerizing mountain landscapes.</p>
            <div class="tour-details">
              <span><i class="bi bi-clock"></i> 7 Days</span>
              <span><i class="bi bi-star-fill"></i> 4.8 (185 reviews)</span>
            </div>
            <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">View Tour</a>
          </div>
        </div>
      </div>

      <!-- Murree & Patriata -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/murree hill.jpg" alt="Murree" class="img-fluid">
            <div class="tour-price">PKR 25,000</div>
          </div>
          <div class="tour-content">
            <h4>Murree & Patriata</h4>
            <p>Enjoy the cool hill station vibes, chair lifts, and pine forests of Murree.</p>
            <div class="tour-details">
              <span><i class="bi bi-clock"></i> 3 Days</span>
              <span><i class="bi bi-star-fill"></i> 4.7 (142 reviews)</span>
            </div>
            <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">View Tour</a>
          </div>
        </div>
      </div>

      <!-- Fairy Meadows -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Fairy Medows.avif" alt="Fairy Meadows" class="img-fluid">
            <div class="tour-price">PKR 45,000</div>
          </div>
          <div class="tour-content">
            <h4>Fairy Meadows Trek</h4>
            <p>Hike to the world-famous Fairy Meadows with stunning views of Nanga Parbat.</p>
            <div class="tour-details">
              <span><i class="bi bi-clock"></i> 6 Days</span>
              <span><i class="bi bi-star-fill"></i> 4.9 (167 reviews)</span>
            </div>
            <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">View Tour</a>
          </div>
        </div>
      </div>

      <!-- Karachi & Gwadar -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Karachi & Gwadar Beaches.jpg" alt="Karachi Beaches" class="img-fluid">
            <div class="tour-price">PKR 30,000</div>
          </div>
          <div class="tour-content">
            <h4>Karachi & Gwadar Beaches</h4>
            <p>Relax at Clifton, Hawksbay, and explore Gwadar’s golden sand beaches.</p>
            <div class="tour-details">
              <span><i class="bi bi-clock"></i> 4 Days</span>
              <span><i class="bi bi-star-fill"></i> 4.6 (120 reviews)</span>
            </div>
            <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">View Tour</a>
          </div>
        </div>
      </div>

      <!-- Swat Valley -->
      <div class="col-lg-4 col-md-6 mb-4">
        <div class="tour-card">
          <div class="tour-image">
            <img src="assets/img/Swat valley.png" alt="Swat Valley" class="img-fluid">
            <div class="tour-price">PKR 50,000</div>
          </div>
          <div class="tour-content">
            <h4>Swat Valley Experience</h4>
            <p>Known as the Switzerland of the East, explore Malam Jabba, Kalam, and riverside views.</p>
            <div class="tour-details">
              <span><i class="bi bi-clock"></i> 6 Days</span>
              <span><i class="bi bi-star-fill"></i> 4.8 (175 reviews)</span>
            </div>
            <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">View Tour</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

        <!-- CTA Section -->
        <div class="row" data-aos="fade-up" data-aos-delay="700">
          <div class="col-12">
            <div class="cta-section text-center">
              <h3>Not Sure What to Choose?</h3>
              <p>Our travel experts are here to help you find the perfect tour based on your preferences and budget.</p>
              <div class="cta-buttons">
                <a href="{{route('contact')}}" class="btn btn-primary me-3">Contact Our Experts</a>
                <a href="{{route('toursdetails')}}" class="btn btn-outline-primary">Take Our Travel Quiz</a>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Travel Tours Section -->

  </main>

 @endsection