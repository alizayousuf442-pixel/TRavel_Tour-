<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Libertinus+Keyboard&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="assets/img/Tour logo.png" rel="icon">
    <link rel="stylesheet" href="assets/css/login.css">

    <title>Log In Page</title>

 
  </head>
  <body>
    
    <div class="position-relative">
      <!-- Background image -->
      <div class="Image" style="background-image:url('assets/img/Tour images.jpg'); background-size:center; background-position:center;" ></div>

      <!-- Form -->
      <div class="login">
        <div class="login-box animated-form">
          <h1 class="heading text-center text-uppercase" style="color:#008cad;">Welcome</h1>
          <p class="paragraph text-center">Login with email</p>
          
          <form action="{{route('login')}}" method="POST">
              @csrf
            <label>Email:</label>
            <input type="text" name="email" class="custom-input">

            <label class="mt-3">Password:</label>
            <input type="password" name="password" class="custom-input">

            <div class="d-flex justify-content-center align-items-center mt-3">
              <button class="btn" type="Submit">Submit</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
