<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makeover Beauty Salon</title>
    <link rel="icon" type="image/x-icon" href="images/favicon.png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Boxicons & Google Fonts -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/jquery.fancybox.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/our_work.css">
    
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
          <li class="nav-item"><a class="nav-link px-3" href="index.php#banner">Home</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="index.php#about">About</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="our_work.php">Our work</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link px-3" href="index.php#contact">Contact</a></li>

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
            <span class="navbar-text me-3">
              Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </span>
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


<!-- <nav class="navbar navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">Makeover Beauty Salon</a>
    </div>
</nav> -->
<br>
<br>
<!-- Sections -->
<section class="bg-dark text-white py-5">
  <div class="container">
    
<!-- Hair Design & Style Box -->
<section id="hairstyling-section" class=" text-white py-5">
<div class="bordered-box mb-5">
  <div class="row align-items-center">
    <div class="col-md-6 text-center">
      <img src="images/hairstyle1.jpeg" alt="Hair Styling" class="img-fluid" style="max-width: 400px; max-height: 400px;">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Hair Design & Style</h2>
      <hr class="bg-light" style="width: 60px;">
      <p>Whether you have a specific haircut & style in mind or you are looking for a professional to help pick the one that suits you best, we've got you covered! Our experienced hair stylists are here to create the unique look for you.</p>
      <a href="services.php" class="btn btn-info" align-items-center >more info</a>
    </div>
  </div>
</div>
</section>

<!-- Makeup Box -->
<section id="makeup-section" class="text-white py-5">
<div class="bordered-box mb-5">
  <div class="row align-items-center flex-md-row-reverse">
    <div class="col-md-6 text-center">
      <img src="images/makeup1.jpeg" alt="Makeup" class="img-fluid" style="max-width: 400px; max-height: 400px;">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Makeup</h2>
      <hr class="bg-light" style="width: 60px;">
      <p>Our makeup artists are excited to take your look to the next level while still making you feel like you. We use only popular and high-end makeup brands. You can keep your preferred makeup or let us experiment with new colors & styles.</p>
      <a href="services.php" class="btn btn-info" align-items-center >more info</a>

    </div>
  </div>
</div>
</section>

<!-- Facial Box -->
<section id="facial-section" class="text-white py-5">
<div class="bordered-box mb-5">
  <div class="row align-items-center">
    <div class="col-md-6 text-center">
      <img src="images/facial1.jpeg" alt="Facial" class="img-fluid" style="max-width: 400px; max-height: 400px;">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Facial</h2>
      <hr class="bg-light" style="width: 60px;">
      <p>Treat your skin to the care it deserves with our luxurious facial treatments. Whether you’re combating dryness, acne, or signs of aging, our skilled estheticians customize every facial to your skin type and goals.</p>
      <a href="services.php" class="btn btn-info" align-items-center >more info</a>
    </div>
  </div>
</div>
</section>

<!-- Waxing Box -->
<section id="waxing-section" class="text-white py-5">
<div class="bordered-box mb-5">
  <div class="row align-items-center flex-md-row-reverse">
    <div class="col-md-6 text-center">
      <img src="images/waxing.png" alt="Waxing" class="img-fluid" style="max-width: 400px; max-height: 400px;">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Waxing</h2>
      <hr class="bg-light" style="width: 60px;">
      <p>Achieve silky-smooth skin with our gentle and effective waxing services. Using premium wax formulas and precise techniques, we ensure a thorough hair removal experience with minimal irritation. Whether it’s your legs, arms, underarms, bikini line, or a full-body wax</p>
      <a href="services.php" class="btn btn-info" align-items-center >more info</a>
    </div>
  </div>
</div>
</section>

<!-- Haircut Box -->
<section id="haircut-section" class="text-white py-5">
<div class="bordered-box mb-5">
  <div class="row align-items-center">
    <div class="col-md-6 text-center">
      <img src="images/haircut1.jpeg" alt="Haircut" class="img-fluid" style="max-width: 400px; max-height: 400px;">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Haircut</h2>
      <hr class="bg-light" style="width: 60px;">
      <p>Transform your look with a fresh, stylish haircut tailored just for you. Our experienced stylists stay up-to-date with the latest trends and techniques, ensuring you get a cut that complements your face shape, hair texture, and personal style. </p>
      <a href="services.php" class="btn btn-info" align-items-center >more info</a>
    </div>
  </div>
</div>
</section>

<!-- Manicure & Pedicure Box -->
<section id="manicure-section" class="text-white py-5">
<div class="bordered-box mb-5">
  <div class="row align-items-center flex-md-row-reverse">
    <div class="col-md-6 text-center">
      <img src="images/mani-pedi.jpg" alt="Manicure & Pedicure" class="img-fluid" style="max-width: 400px; max-height: 400px;
      ">
    </div>
    <div class="col-md-6">
      <h2 class="fw-bold">Manicure & Pedicure</h2>
      <hr class="bg-light" style="width: 60px;">
      <p> Pamper your hands and feet with our deluxe manicure and pedicure services. We offer a relaxing experience that includes nail trimming, shaping, cuticle care, exfoliation, massage, and polish of your choice.</p>
      <a href="services.php" class="btn btn-info" align-items-center >more info</a>
    </div>
  </div>
</div>
</section>

</section>
</body>


<!--  services javascript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    console.log("Page Loaded Successfully!");

    // Smooth Scroll for Internal Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function(e) {
            e.preventDefault();
            const targetId = this.getAttribute("href").substring(1);
            const targetSection = document.getElementById(targetId);
            if (targetSection) {
                window.scrollTo({
                    top: targetSection.offsetTop - 50,
                    behavior: "smooth"
                });
            }
        });
    });

    // Highlight Sections on Scroll
    window.addEventListener("scroll", function() {
        let sections = document.querySelectorAll(".section");
        sections.forEach(section => {
            let rect = section.getBoundingClientRect();
            if (rect.top < window.innerHeight / 2 && rect.bottom > window.innerHeight / 2) {
                section.style.transform = "scale(1.02)";
                section.style.transition = "0.3s";
            } else {
                section.style.transform = "scale(1)";
            }
        });
    });
});
</script>

            

    