@extends('User.master')
@section('content')

<main class="main">

  <!-- Page Title -->
  <div class="page-title dark-background" data-aos="fade" style="background-image: url(assets/img/banners.jpg);">
    <div class="container position-relative">
      <h1>Frequently Asked Questions</h1>
      <p>Find answers about tour packages, bookings, WhatsApp support, blogs, and customer testimonials.</p>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{route('index')}}">Home</a></li>
          <li class="current">Frequently Asked Questions</li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->

  <!-- Faq Section -->
  <section id="faq" class="faq section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row align-items-start gy-4">
        
        <!-- Sidebar -->
        <div class="col-lg-5" data-aos="fade-up" data-aos-delay="200">
          <div class="faq-sidebar">
            <div class="faq-image">
              <img src="assets/img/bannerimage.jpg" alt="FAQ Image" class="img-fluid" loading="lazy">
            </div>
            <div class="contact-box">
              <h3><i class="bi bi-whatsapp"></i> WhatsApp Support</h3>
              <p>For quick help with packages or bookings, reach us anytime on WhatsApp.</p>
              <a href="https://wa.me/923001234567" target="_blank" class="btn-contact">Chat on WhatsApp</a>
            </div>
          </div>
        </div>

        <!-- FAQ Tabs -->
        <div class="col-lg-7">
          <div class="faq-tabs">
            <ul class="nav nav-pills mb-4" id="faqTabs-faq" role="tablist" data-aos="fade-up" data-aos-delay="100">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tour-tab" data-bs-toggle="pill" data-bs-target="#tour-faq" type="button" role="tab">Tour Packages</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="booking-tab" data-bs-toggle="pill" data-bs-target="#booking-faq" type="button" role="tab">Booking</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="blog-tab" data-bs-toggle="pill" data-bs-target="#blog-faq" type="button" role="tab">Blog</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="testimonial-tab" data-bs-toggle="pill" data-bs-target="#testimonial-faq" type="button" role="tab">Testimonials</button>
              </li>
            </ul>

            <div class="tab-content" id="faqTabsContent-faq">

              <!-- Tour Package FAQs -->
              <div class="tab-pane fade show active" id="tour-faq" role="tabpanel" aria-labelledby="tour-tab">
                <div class="accordion" id="tourAccordion">
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="150">
                    <h3>What tour packages do you offer?</h3>
                    <div class="faq-content">
                      <p>We provide city tours, adventure trips, cultural experiences, and customizable private tours across Pakistan.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <h3>Can I customize my tour package?</h3>
                    <div class="faq-content">
                      <p>Yes! You can request a custom package by contacting us on WhatsApp with your travel preferences.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>
                </div>
              </div>

              <!-- Booking FAQs -->
              <div class="tab-pane fade" id="booking-faq" role="tabpanel" aria-labelledby="booking-tab">
                <div class="accordion" id="bookingAccordion">
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="150">
                    <h3>How do I book a tour?</h3>
                    <div class="faq-content">
                      <p>You can book directly on our website under the <strong>Tour Packages</strong> section or confirm via WhatsApp.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <h3>Can I cancel or reschedule?</h3>
                    <div class="faq-content">
                      <p>Yes, changes are possible up to 48 hours before departure. Cancellation charges may apply depending on the package.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>
                </div>
              </div>

              <!-- Blog FAQs -->
              <div class="tab-pane fade" id="blog-faq" role="tabpanel" aria-labelledby="blog-tab">
                <div class="accordion" id="blogAccordion">
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="150">
                    <h3>What can I find in your blog?</h3>
                    <div class="faq-content">
                      <p>Our blog features travel guides, destination highlights, cultural tips, and stories from past tours.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                    <h3>How often do you update your blog?</h3>
                    <div class="faq-content">
                      <p>We post new articles and travel tips every week to keep you updated with the best travel information.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>
                </div>
              </div>

              <!-- Testimonials FAQs -->
              <div class="tab-pane fade" id="testimonial-faq" role="tabpanel" aria-labelledby="testimonial-tab">
                <div class="accordion" id="testimonialAccordion">
                  <div class="faq-item" data-aos="fade-up" data-aos-delay="150">
                    <h3>Where can I read customer testimonials?</h3>
                    <div class="faq-content">
                      <p>You can find real customer reviews and testimonials on our website under the <strong>Testimonials</strong> section.</p>
                    </div>
                    <i class="bi bi-chevron-down faq-toggle"></i>
                  </div>

                  
                    <h3 class="text-center mt-3">Can you want to share your own experience?</h3>
<div class="faq-content">
  <p class="text-center">Absolutely! After your trip, you can submit your feedback using the form below:</p>
 <form action="" method="POST" class="mt-4 p-4 shadow rounded bg-light border" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <!-- Full Name -->
        <div class="col-md-6">
            <label class="form-label fw-semibold"><i class="bi bi-person-circle me-2"></i>Full Name</label>
            <input type="text" name="name" class="form-control border shadow-sm" placeholder="Enter your name" required>
        </div>

        <!-- Email -->
        <div class="col-md-6">
            <label class="form-label fw-semibold"><i class="bi bi-envelope-at me-2"></i>Email Address</label>
            <input type="email" name="email" class="form-control border shadow-sm" placeholder="Enter your email" required>
        </div>

        <!-- Message -->
        <div class="col-12">
            <label class="form-label fw-semibold"><i class="bi bi-chat-square-dots me-2"></i>Your Feedback</label>
            <textarea name="message" class="form-control border shadow-sm" rows="4" placeholder="Write your experience..." required></textarea>
        </div>

        <!-- Image -->
        <div class="col-12">
            <label class="form-label fw-semibold"><i class="bi bi-image me-2"></i>Your Photo (optional)</label>
            <input type="file" name="image" class="form-control border shadow-sm" accept="image/*">
        </div>

        <!-- Submit Button -->
        <div class="col-12 text-center">
            <button type="submit" class="btn px-5 py-2 rounded-pill shadow">
                <i class="bi bi-send-fill me-2"></i>Submit Testimonial
            </button>
        </div>
    </div>
</form>

  <!-- Success Message -->
  @if(session('success'))
    <div class="alert alert-success mt-3 shadow-sm">
      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
    </div>
  @endif
</div>
<i class="bi bi-chevron-down faq-toggle"></i>

  </section><!-- /Faq Section -->

</main>
@endsection
