@extends('User.master')
@section('content')

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/banners.jpg);">
      <div class="container position-relative">
        <h1>Destinations</h1>
        <p>Discover Pakistan’s breathtaking landscapes, ancient heritage, and coastal beauty all in one journey.</p>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="{{route('index')}}">Home</a></li>
            <li class="current">Destinations</li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

    <!-- Travel Destinations Section -->
    <section id="travel-destinations" class="travel-destinations section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-8 mx-auto text-center">
            <h2>Popular Destinations in Pakistan</h2>
            <p class="mb-5">From snow-capped mountains and lush valleys to golden beaches and historical wonders, Pakistan offers captivating experiences for every traveler.</p>
          </div>
        </div>

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="destination-filters isotope-filters" data-aos="fade-up" data-aos-delay="200">
            <li data-filter="*" class="filter-active">All Locales</li>
            <li data-filter=".filter-mountain">Mountains & Valleys</li>
            <li data-filter=".filter-historical">Heritage</li>
            <li data-filter=".filter-coastal">Seaside</li>
          </ul><!-- End Destination Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

            <!-- Northern Pakistan -->
            <div class="col-lg-4 col-md-6 destination-item isotope-item filter-mountain">
              <a href="destination-details.html" class="destination-tile">
                <div class="tile-image">
                  <img src="assets/img/pakistan/hunza.jpg" alt="Hunza Valley" class="img-fluid" loading="lazy">
                  <div class="overlay-content">
                    <span class="destination-tag adventure">Nature</span>
                    <div class="destination-info">
                      <h4>Hunza Valley & Skardu</h4>
                      <p>Majestic mountains, crystal lakes, and the warm hospitality of the north.</p>
                      <div class="destination-stats">
                        <span class="tours-available"><i class="bi bi-map"></i> 12 Tours</span>
                        <span class="starting-price">From PKR 35,000</span>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>

            <div class="col-lg-4 col-md-6 destination-item isotope-item filter-mountain">
              <a href="destination-details.html" class="destination-tile">
                <div class="tile-image">
                  <img src="assets/img/pakistan/fairy-meadows.jpg" alt="Fairy Meadows" class="img-fluid" loading="lazy">
                  <div class="overlay-content">
                    <span class="destination-tag trekking">Adventure</span>
                    <div class="destination-info">
                      <h4>Fairy Meadows & Naran Kaghan</h4>
                      <p>Breathtaking alpine meadows with views of Nanga Parbat, the killer mountain.</p>
                      <div class="destination-stats">
                        <span class="tours-available"><i class="bi bi-map"></i> 8 Treks</span>
                        <span class="starting-price">From PKR 28,000</span>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>

            <!-- Historical -->
            <div class="col-lg-4 col-md-6 destination-item isotope-item filter-historical">
              <a href="destination-details.html" class="destination-tile">
                <div class="tile-image">
                  <img src="assets/img/pakistan/lahore-fort.jpg" alt="Lahore Fort" class="img-fluid" loading="lazy">
                  <div class="overlay-content">
                    <span class="destination-tag cultural">Heritage</span>
                    <div class="destination-info">
                      <h4>Lahore Fort & Badshahi Mosque</h4>
                      <p>Witness the grandeur of Mughal architecture in the heart of Lahore.</p>
                      <div class="destination-stats">
                        <span class="tours-available"><i class="bi bi-map"></i> 10 Excursions</span>
                        <span class="starting-price">From PKR 5,000</span>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>

            <div class="col-lg-4 col-md-6 destination-item isotope-item filter-historical">
              <a href="destination-details.html" class="destination-tile">
                <div class="tile-image">
                  <img src="assets/img/pakistan/mohenjodaro.jpg" alt="Mohenjo-Daro" class="img-fluid" loading="lazy">
                  <div class="overlay-content">
                    <span class="destination-tag ancient">Historic</span>
                    <div class="destination-info">
                      <h4>Mohenjo-Daro & Taxila</h4>
                      <p>Explore ancient Indus Valley and Gandhara civilizations, UNESCO World Heritage sites.</p>
                      <div class="destination-stats">
                        <span class="tours-available"><i class="bi bi-map"></i> 6 Heritage Tours</span>
                        <span class="starting-price">From PKR 12,000</span>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>

            <!-- Coastal -->
            <div class="col-lg-4 col-md-6 destination-item isotope-item filter-coastal">
              <a href="destination-details.html" class="destination-tile">
                <div class="tile-image">
                  <img src="assets/img/pakistan/gwadar.jpg" alt="Gwadar Beach" class="img-fluid" loading="lazy">
                  <div class="overlay-content">
                    <span class="destination-tag seaside">Coastal</span>
                    <div class="destination-info">
                      <h4>Gwadar & Kund Malir</h4>
                      <p>Golden beaches, turquoise waters, and serene sunsets along the Makran coast.</p>
                      <div class="destination-stats">
                        <span class="tours-available"><i class="bi bi-map"></i> 9 Getaways</span>
                        <span class="starting-price">From PKR 18,000</span>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>

            <div class="col-lg-4 col-md-6 destination-item isotope-item filter-coastal">
              <a href="destination-details.html" class="destination-tile">
                <div class="tile-image">
                  <img src="assets/img/pakistan/karachi-beach.jpg" alt="Karachi Beach" class="img-fluid" loading="lazy">
                  <div class="overlay-content">
                    <span class="destination-tag leisure">Seaside</span>
                    <div class="destination-info">
                      <h4>Karachi & Ormara Beaches</h4>
                      <p>Relax at Clifton, Hawksbay, and hidden gems along Balochistan’s coast.</p>
                      <div class="destination-stats">
                        <span class="tours-available"><i class="bi bi-map"></i> 11 Journeys</span>
                        <span class="starting-price">From PKR 8,000</span>
                      </div>
                    </div>
                  </div>
                </div>
              </a>
            </div>

          </div><!-- End Destinations Container -->

        </div>

        <div class="row mt-5">
          <div class="col-lg-10 mx-auto text-center" data-aos="fade-up" data-aos-delay="400">
            <div class="planning-assistance">
              <div class="assistance-content">
                <h3>Plan Your Perfect Tour Across Pakistan</h3>
                <p>Not sure which destination to choose? Our expert guides can help craft the perfect Pakistani travel experience for you.</p>
                <div class="assistance-actions">
                  <a href="{{route('contact')}}" class="btn btn-primary">Get Free Travel Consultation</a>
                  <a href="{{route('tours')}}" class="btn btn-outline">Explore All Tours</a>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Travel Destinations Section -->

  </main>

@endsection
