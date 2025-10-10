<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tour Admin Dashboard</title>
  <!-- Bootstrap CSS -->
  <link href="{{asset('assets/img/Tour logo.png') }}"rel="icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">


</head>
<body>

<div class="sidebar" id="sidebar">
  <h4 class="text-white mb-4">🌍 Tour Admin</h4>

  <a href="#" class="active"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
  <a href="#"><i class="fas fa-calendar-check me-2"></i> Bookings</a>
  <a href="#"><i class="fas fa-users me-2"></i> Users</a>
  <a href="#"><i class="fas fa-suitcase-rolling me-2"></i> Packages</a>
  <a href="#"><i class="fas fa-chart-line me-2"></i> Reports</a>
  <a href="{{ route('admin.blogs.index') }}">
    <i class="fas fa-blog me-2"></i> Blog
</a>

<a href="{{ route('admin.contacts.index') }}">
  <i class="fas fa-address-book me-2"></i> Contact Messages
</a>
<li class="nav-item">
    <a class="nav-link" href="{{ route('admin.testimonials.index') }}">
        <i class="fas fa-plus-circle me-2"></i> Add Testimonial
    </a>
</li>

  <a href="#"><i class="fas fa-cog me-2"></i> Settings</a>
   <a href="{{ url('/') }}"><i class="fas fa-home me-2"></i> Back to Website</a>

  <!-- Stylish Logout Button -->
  <button class="btn btn-danger w-100 mt-4">
    <i class="fas fa-sign-out-alt me-2"></i> Logout
  </button>
</div>

  <!-- Content -->
  <div class="content">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light mb-4">
      <div class="container-fluid">
       
        <span class="navbar-brand fw-bold">Welcome Admin</span>
         <button class="btn btn-primary d-lg-none d-flex ms-auto" id="sidebarToggle">☰</button>
      </div>
    </nav>


    @yield('content')

      <script>
    // Sidebar Toggle for Mobile
    document.getElementById("sidebarToggle").addEventListener("click", function () {
      document.getElementById("sidebar").classList.toggle("active");
    });
    </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</body>
</html>