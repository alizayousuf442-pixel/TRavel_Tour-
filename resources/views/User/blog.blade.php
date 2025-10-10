
@extends('User.master')
@section('content')

  <main class="main">

    <!-- Page Title -->
   <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/banners.jpg);">
  <div class="container position-relative">
    <h1>Travel Blog</h1>
    <p>Discover inspiring stories, travel tips, and guides to make your journeys unforgettable.</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="{{route('index')}}">Home</a></li>
        <li class="current">Blog</li>
      </ol>
    </nav>
  </div>
</div>

    </div><!-- End Page Title -->

<!-- Blog Hero Section -->
<section id="blog-hero" class="blog-hero section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="blog-grid">

      <!-- Main Featured Post -->
      <article class="blog-item main-feature" data-aos="fade-up">
        <img src="assets/img/top image.jpg" alt="Blog Image" class="img-fluid">
        <div class="blog-content">
          <div class="post-meta">
            <span class="date">Aug. 10th, 2025</span>
            <span class="category">Travel Tips</span>
          </div>
          <h2 class="post-title">
            <a href="{{route('blogsdtl')}}" title="Top 10 Must-Visit Destinations in Pakistan">Top 10 Must-Visit Destinations in Pakistan</a>
          </h2>
          <p class="post-excerpt">From the serene valleys of Hunza to the historic streets of Lahore, discover the best destinations to explore across Pakistan.</p>
        </div>
      </article><!-- End Main Featured Post -->

    <!-- Secondary Featured Posts -->
<div class="secondary-features">
  <article class="blog-item" data-aos="fade-up" data-aos-delay="100">
    <img src="assets/img/hiking pakistan.jpg" alt="Hiking in Pakistan" class="img-fluid">
    <div class="blog-content">
      <div class="post-meta">
        <span class="date">Aug. 8th, 2025</span>
        <span class="category">Adventure</span>
      </div>
      <h3 class="post-title">
        <a href="blog-details.html" title="Hiking Trails You Can’t Miss in Northern Pakistan">
          Hiking Trails You Can’t Miss in Northern Pakistan
        </a>
      </h3>
    </div>
  </article>

  <article class="blog-item" data-aos="fade-up" data-aos-delay="200">
    <img src="assets/img/lahore.jpg" alt="Lahore Heritage" class="img-fluid">
    <div class="blog-content">
      <div class="post-meta">
        <span class="date">Aug. 5th, 2025</span>
        <span class="category">Culture</span>
      </div>
      <h3 class="post-title">
        <a href="blog-details.html" title="Exploring the Heritage Sites of Lahore">
          Exploring the Heritage Sites of Lahore
        </a>
      </h3>
    </div>
  </article>
</div><!-- End Secondary Features -->


      <!-- Regular Posts Grid -->
      <div class="regular-posts">
        <article class="blog-item" data-aos="fade-up" data-aos-delay="300">
          <img src="assets/img/steet food.jpg" alt="Blog Image" class="img-fluid">
          <div class="blog-content">
            <div class="post-meta">
              <span class="date">Aug. 3rd, 2025</span>
              <span class="category">Food & Travel</span>
            </div>
            <h3 class="post-title">
              <a href="blog-details.html" title="Street Food Adventures in Karachi">Street Food Adventures in Karachi</a>
            </h3>
          </div>
        </article>

        <article class="blog-item" data-aos="fade-up" data-aos-delay="400">
          <img src="assets/img/A Complete Guide to Visiting Skardu.png" alt="Blog Image" class="img-fluid">
          <div class="blog-content">
            <div class="post-meta">
              <span class="date">Jul. 29th, 2025</span>
              <span class="category">Travel Guide</span>
            </div>
            <h3 class="post-title">
              <a href="blog-details.html" title="A Complete Guide to Visiting Skardu">A Complete Guide to Visiting Skardu</a>
            </h3>
          </div>
        </article>

        <article class="blog-item" data-aos="fade-up" data-aos-delay="500">
          <img src="assets/img/Fairy Medows.avif" alt="Blog Image" class="img-fluid">
          <div class="blog-content">
            <div class="post-meta">
              <span class="date">Jul. 20th, 2025</span>
              <span class="category">Travel Stories</span>
            </div>
            <h3 class="post-title">
              <a href="blog-details.html" title="My Journey to Fairy Meadows – A Hidden Paradise">My Journey to Fairy Meadows – A Hidden Paradise</a>
            </h3>
          </div>
        </article>
      </div><!-- End Regular Posts -->

    </div>

  </div>

</section><!-- /Blog Hero Section -->

<!-- Blog Posts Section -->
<section id="blog-posts" class="blog-posts section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

      <div class="col-lg-4">
        <article>
          <div class="post-img">
            <img src="assets/img/hunza image.jpg" alt="Hunza Valley Travel" class="img-fluid">
          </div>
          <p class="post-category">Travel</p>
          <h2 class="title">
            <a href="blog-details.html">Discovering the Magical Beauty of Hunza Valley</a>
          </h2>
          <div class="d-flex align-items-center">
            <img src="assets/img/person/person-f-12.webp" alt="Author" class="img-fluid post-author-img flex-shrink-0">
            <div class="post-meta">
              <p class="post-author">Maria Khan</p>
              <p class="post-date">
                <time datetime="2025-07-15">July 15, 2025</time>
              </p>
            </div>
          </div>
        </article>
      </div><!-- End post list item -->

      <div class="col-lg-4">
        <article>
          <div class="post-img">
            <img src="assets/img/blog/blog-post-2.webp" alt="Pakistan Cricket" class="img-fluid">
          </div>
          <p class="post-category">Sports</p>
          <h2 class="title">
            <a href="blog-details.html">Pakistan’s Cricket Fever: Why It’s More Than Just a Game</a>
          </h2>
          <div class="d-flex align-items-center">
            <img src="assets/img/person/person-f-13.webp" alt="Author" class="img-fluid post-author-img flex-shrink-0">
            <div class="post-meta">
              <p class="post-author">Ali Raza</p>
              <p class="post-date">
                <time datetime="2025-06-05">June 5, 2025</time>
              </p>
            </div>
          </div>
        </article>
      </div><!-- End post list item -->

      <div class="col-lg-4">
        <article>
          <div class="post-img">
            <img src="assets/img/pak.png" alt="Pakistani Music" class="img-fluid">
          </div>
          <p class="post-category">Entertainment</p>
          <h2 class="title">
            <a href="blog-details.html">The Rise of Pakistani Music: Coke Studio and Beyond</a>
          </h2>
          <div class="d-flex align-items-center">
            <img src="assets/img/person/person-m-10.webp" alt="Author" class="img-fluid post-author-img flex-shrink-0">
            <div class="post-meta">
              <p class="post-author">Saad Ahmed</p>
              <p class="post-date">
                <time datetime="2025-06-22">June 22, 2025</time>
              </p>
            </div>
          </div>
        </article>
      </div><!-- End post list item -->

      <div class="col-lg-4">
        <article>
          <div class="post-img">
            <img src="assets/img/festivals.png" alt="Shandur Polo Festival" class="img-fluid">
          </div>
          <p class="post-category">Festivals</p>
          <h2 class="title">
            <a href="blog-details.html">Shandur Polo Festival: The World’s Highest Polo Ground</a>
          </h2>
          <div class="d-flex align-items-center">
            <img src="assets/img/person/person-f-14.webp" alt="Author" class="img-fluid post-author-img flex-shrink-0">
            <div class="post-meta">
              <p class="post-author">Sana Javed</p>
              <p class="post-date">
                <time datetime="2025-06-30">June 30, 2025</time>
              </p>
            </div>
          </div>
        </article>
      </div><!-- End post list item -->

      <div class="col-lg-4">
        <article>
          <div class="post-img">
            <img src="assets/img/streets food.png" alt="Karachi Food" class="img-fluid">
          </div>
          <p class="post-category">Food</p>
          <h2 class="title">
            <a href="blog-details.html">Street Food in Karachi: A Culinary Adventure</a>
          </h2>
          <div class="d-flex align-items-center">
            <img src="assets/img/person/person-m-11.webp" alt="Author" class="img-fluid post-author-img flex-shrink-0">
            <div class="post-meta">
              <p class="post-author">Bilal Sheikh</p>
              <p class="post-date">
                <time datetime="2025-07-01">July 1, 2025</time>
              </p>
            </div>
          </div>
        </article>
      </div><!-- End post list item -->

      <div class="col-lg-4">
        <article>
          <div class="post-img">
            <img src="assets/img/Cinema.png" alt="Pakistani Cinema" class="img-fluid">
          </div>
          <p class="post-category">Entertainment</p>
          <h2 class="title">
            <a href="blog-details.html">Pakistani Cinema is Back: New Wave of Films</a>
          </h2>
          <div class="d-flex align-items-center">
            <img src="assets/img/person/person-f-15.webp" alt="Author" class="img-fluid post-author-img flex-shrink-0">
            <div class="post-meta">
              <p class="post-author">Hira Ali</p>
              <p class="post-date">
                <time datetime="2025-07-10">July 10, 2025</time>
              </p>
            </div>
          </div>
        </article>
      </div><!-- End post list item -->

    </div>
  </div>

</section><!-- /Blog Posts Section -->


    <!-- Pagination 2 Section -->
    <section id="pagination-2" class="pagination-2 section">

      <div class="container">
        <div class="d-flex justify-content-center">
          <ul>
            <li><a href="#"><i class="bi bi-chevron-left"></i></a></li>
            <li><a href="#">1</a></li>
            <li><a href="#" class="active">2</a></li>
            <li><a href="#">3</a></li>
            <li><a href="#">4</a></li>
            <li>...</li>
            <li><a href="#">10</a></li>
            <li><a href="#"><i class="bi bi-chevron-right"></i></a></li>
          </ul>
        </div>
      </div>

    </section><!-- /Pagination 2 Section -->

  </main>

  @endsection