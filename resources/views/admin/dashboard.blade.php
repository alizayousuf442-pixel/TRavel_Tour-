@extends('admin.master')
@section('content')
    <!-- Dashboard Cards -->
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card text-center p-3">
          <h5>Users</h5>
          <h2 class="text-primary">120</h2>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <h5>Bookings</h5>
          <h2 class="text-success">85</h2>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <h5>Revenue</h5>
          <h2 class="text-info">$12,300</h2>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-3">
          <h5>Packages</h5>
          <h2 class="text-warning">40</h2>
        </div>
      </div>
    </div>

    <!-- Chart + Announcements -->
    <div class="row mt-5 g-4">
      <div class="col-lg-6">
        <div class="card p-3">
          <h5>Revenue Growth</h5>
          <canvas id="revenueChart"></canvas>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="card p-3 " style="height:500px; width:100%;">
          <h5>Latest Announcements</h5>
          <ul class="list-group list-group-flush">
           <ul class="list-group">
  <li class="list-group-item">🚀 New Dubai Package Launched</li>
  <li class="list-group-item">🎉 Holiday Discount Offers</li>
  <li class="list-group-item">✈️ Flight Updates for Europe</li>
  <li class="list-group-item">🏝️ Maldives Package Sold Out</li>
  <li class="list-group-item">🌍 Explore Our New Asia Tour Deals</li>
  <li class="list-group-item">🛳️ Cruise Trips Available for Summer 2025</li>
  <li class="list-group-item">🏔️ Switzerland Winter Packages Released</li>
  <li class="list-group-item">🕌 Special Umrah Packages – Limited Seats</li>
  <li class="list-group-item">💼 Corporate Travel Discounts Now Live</li>
  <li class="list-group-item">🎁 Book Early & Get Free Hotel Upgrades</li>
  <li class="list-group-item">📅 Upcoming Events: Travel Expo 2025</li>
  <li class="list-group-item">🛒 Flash Sale on Turkey Packages – 48 Hrs Only</li>
</ul>

          </ul>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="mt-5">
      <h3 class="mb-3">Recent Bookings</h3>
      <div class="card p-3">
        <table class="table">
          <thead>
            <tr>
              <th>#</th>
              <th>Customer</th>
              <th>Package</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Alice</td>
              <td>Dubai Tour</td>
              <td><span class="badge bg-success">Confirmed</span></td>
              <td>2025-09-25</td>
            </tr>
            <tr>
              <td>2</td>
              <td>Bob</td>
              <td>Turkey Trip</td>
              <td><span class="badge bg-warning">Pending</span></td>
              <td>2025-09-24</td>
            </tr>
            <tr>
              <td>3</td>
              <td>Charlie</td>
              <td>Maldives</td>
              <td><span class="badge bg-danger">Cancelled</span></td>
              <td>2025-09-23</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Bootstrap & Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    // Sidebar Toggle for Mobile
    document.getElementById("sidebarToggle").addEventListener("click", function () {
      document.getElementById("sidebar").classList.toggle("active");
    });

    // Revenue Chart
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Revenue ($)',
          data: [2000, 4000, 3000, 6000, 7000, 9000],
          backgroundColor: 'rgba(0,140,173,0.2)',
          borderColor: 'rgba(0,140,173,1)',
          borderWidth: 2,
          tension: 0.3,
          fill: true,
          pointBackgroundColor: 'rgba(0,140,173,1)'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } }
      }
    });
  </script>
@endsection