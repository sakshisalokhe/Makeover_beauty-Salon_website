<?php
session_start();

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Makeover Salon</title>
  <link rel="icon" type="image/x-icon" href="images/favicon.png">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


  <!-- Boxicons & Google Fonts -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <!-- Additional CSS Files -->
  <link rel="stylesheet" href="css/themify-icons.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/jquery.fancybox.min.css">
  <link rel="stylesheet" href="css/style.css">

  <style>
    body {
      background: url('images/bg1.jpeg') no-repeat center center fixed;
      background-size: cover;
      padding-top: 80px; /* to prevent content being hidden behind fixed header */
    }
  </style>
</head>
<body>
  <!-- Header & Navbar -->
<header>
  <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top py-2">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold d-flex align-items-center" href="index.php">
        <i class='bx bxs-spa me-2 fs-4'></i> Makeover Beauty Salon
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
              aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <!-- Main Navigation Links -->
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-center">
          <li class="nav-item"><a class="nav-link px-3" href="#banner">Home</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="our_work.php">Our work</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="#contact">Contact</a></li>

          <!-- Mobile view options (visible on screens smaller than lg) -->
          <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item d-lg-none">
              <span class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="user_dashboard.php">Dashboard</a>
            </li>
            <li class="nav-item d-lg-none">
              <a class="nav-link" href="logout.php">Logout</a>
            </li>
          <?php else: ?>
            <li class="nav-item d-lg-none">
              <a class="nav-link" href="login.html">Login</a>
            </li>
            <li class="nav-item d-lg-none">
              <a class="nav-link" href="signup.html">Signup</a>
            </li>
          <?php endif; ?>
        </ul>

        <!-- Desktop view options (visible on lg and up) -->
        <div class="d-none d-lg-flex gap-2 ms-lg-3">
          <?php if(isset($_SESSION['user_id'])): ?>
            <div style="display: flex; align-items: center; background:rgb(212, 193, 193); border-radius: 10px; padding: 10px 20px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif;">

            <div class="icon-container">
            <i class='bx bx-smile bx-md'></i> 
            <div class="details"></div>
            <span class="navbar-text me-3">
              Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
            </div>
            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
          <?php else: ?>
            <a href="login.html" class="btn btn-outline-primary">Login</a>
            <a href="signup.html" class="btn btn-outline-secondary">Signup</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>
</header>

    <!-- Banner Section -->
    <section class="banner" id="banner">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-9">
          <div class="banner-content text-white">
            <span>Beauty Center</span>
            <i>-Dhruvi Solanki</i>
            <h2>Beauty and success starts here.</h2>
            <p>Your beauty, our responsibility. Enjoy our services now.</p>
            <a href="appointment.php" class="btn btn-primary">Reserve Now</a>
          </div>
        </div>
        <div class="col-lg-6 d-none d-lg-block">
          <img src="images/beauty.png" alt="Beauty" class="img-fluid">
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about py-5" id="about">
    <div class="container">
      <div class="text-center mb-4">
        <h1 class="fw-bold text-uppercase">Welcome to Our Salon</h1>
        <p class="text-muted fs-5">Experience Beauty, Elegance, and Confidence</p>
      </div>
      <div class="row align-items-center">
        <div class="col-lg-6 mb-4">
          <img src="images/about.jpg" alt="Salon" class="img-fluid rounded shadow">
        </div>
        <div class="col-lg-6">
          <div class="about-description">
            <p class="lead"><strong>Makeover Beauty Salon</strong> – Where beauty meets perfection.</p>
            <p>We offer the latest and highest-quality beauty services for you and your family. From stunning makeup transformations to expert hairstyling, our professional team is dedicated to making you look and feel your best.</p>
            <p class="fw-bold">Why Choose Us?</p>
            <ul class="list-unstyled">
              <li><span class="material-icons text-pink">content_cut</span> Expert hairstyling, makeup, and skincare services</li>
              <li><span class="material-icons text-blue">person</span> Highly trained and innovative beauty professionals</li>
              <li><span class="material-icons text-green">spa</span> A relaxing and luxurious salon experience</li>
            </ul>
            <a href="appointment.php" class="btn btn-primary mt-3">Book Your Appointment</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Services Section -->
  <section class="services py-5" id="services">
    <div class="container">
      <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
          <article class="card service-card shadow p-3">
            <img src="images/post1.jpeg" alt="Facial Therapy" class="card-img-top">
            <div class="card-body">
              <h4 class="card-title">Facial Therapy</h4>
              <a href="our_work.php#facial-section" class="btn btn-outline-primary">Read More</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="card service-card shadow p-3">
            <img src="images/post5.jpeg" alt="Hair Cut" class="card-img-top">
            <div class="card-body">
              <h4 class="card-title">Hair Cut</h4>
              <a href="our_work.php#haircut-section" class="btn btn-outline-primary">Read More</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="card service-card shadow p-3">
            <img src="images/post6.jpeg" alt="Makeup" class="card-img-top">
            <div class="card-body">
              <h4 class="card-title">Makeup</h4>
              <a href="our_work.php#makeup-section" class="btn btn-outline-primary">Read More</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="card service-card shadow p-3">
            <img src="images/post2.jpeg" alt="Waxing" class="card-img-top">
            <div class="card-body">
              <h4 class="card-title">Waxing</h4>
              <a href="our_work.php#waxing-section" class="btn btn-outline-primary">Read More</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="card service-card shadow p-3">
            <img src="images/post7.jpeg" alt="Manicure & Pedicure" class="card-img-top">
            <div class="card-body">
              <h4 class="card-title">Manicure & Pedicure</h4>
              <a href="our_work.php#manicure-section" class="btn btn-outline-primary">Read More</a>
            </div>
          </article>
        </div>
        <div class="col">
          <article class="card service-card shadow p-3">
            <img src="images/post4.jpeg" alt="Hair Styling" class="card-img-top">
            <div class="card-body">
              <h4 class="card-title">Hair Styling</h4>
              <a href="our_work.php#hairstyling-section" class="btn btn-outline-primary">Read More</a>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

 <!-- contact section -->
 <div class="contact" id="contact">

    <div class="info-container">
        <div class="info-box">
            <i class="fas fa-map-marker-alt"></i>
            <div class="info-text">
                <strong>Our HQ</strong><br>
                Mini nagar, Rawalpada,<br>
                Dahisar(E), Mumbai-400068
            </div>
        </div>
        <div class="info-box">
            <i class="fas fa-clock"></i>
            <div class="info-text">
                <strong>Opening Hours</strong><br>
                Mo. – Fr.: 10:30am – 8:00pm <br>
                Sa.: 10:00am – 8:00pm <br>
                Su: 11:00am - 7:00pm
            </div>
        </div>
        <div class="info-box">
            <i class="fas fa-phone"></i>
            <div class="info-text">
                <strong>Get In Touch</strong><br>
                8169469725 <br> 
                dhruvisolanki@gmail.com
            </div>
        </div>
    </div><br><br>

    <div class="map-container">
    <iframe src="https://www.google.com/maps/embed?pb=!1m12!1m8!1m3!1d3766.7620357602136!2d72.868!3d19.2492!3m2!1i1024!2i768!4f13.1!2m1!1sMini%20Nagar%2C%20Shyam%20Narayan%20Dubey%20Road%2C%20Rawalpada%2C%20Dahisar%20East%2C%20Rawalpada%2C%20Dahisar%20East%2C%20Mumbai%2C%20Maharashtra%20400068%2C%20India!5e0!3m2!1sen!2sin!4v1741546024507!5m2!1sen!2sin" 
      width="600" height="450" 
      style="border:0;" 
      allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>
    </div>
</div>

    <!--script of contact -->
    <script>
      document.getElementById("contactForm").addEventListener("submit", function(event) {
    event.preventDefault();

    let firstName = document.getElementById("firstName").value.trim();
    let lastName = document.getElementById("lastName").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let email = document.getElementById("email").value.trim();
    let message = document.getElementById("message").value.trim();

    if (!firstName || !lastName || !phone || !email || !message) {
        alert("Please fill in all fields.");
        return;
    }

    alert("Message sent successfully!");
    document.getElementById("contactForm").reset();
});

    </script>
    


  <!-- Footer Section -->
  <footer class="footer bg-dark text-light py-4" >
    <div class="container text-center">
      <a href="index.php" class="d-inline-block mb-2">
        <img src="images/beauty.png" alt="Logo" class="img-fluid" style="max-width: 100px;">
      </a>
      <nav class="mb-2">
        <a href="#banner" class="text-light me-3">Home</a>
        <a href="#about" class="text-light me-3">About</a>
        <a href="our_work.php" class="text-light me-3">Our work</a>
        <a href="#services" class="text-light me-3">Service</a>
        <a href="#contact" class="text-light">Contact</a>
      </nav>
      <div class="mb-2">
        <a href="#" class="text-light me-2"><i class="ti-facebook"></i></a>
        <a href="#" class="text-light me-2"><i class="ti-twitter-alt"></i></a>
        <a href="#" class="text-light me-2"><i class="ti-google"></i></a>
        <a href="#" class="text-light"><i class="ti-instagram"></i></a>
      </div>
      <p class="mb-0">&copy; COPYRIGHT 2025 ALL RIGHTS RESERVED.</p>
    </div>
  </footer>

  <!-- Bootstrap Bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
