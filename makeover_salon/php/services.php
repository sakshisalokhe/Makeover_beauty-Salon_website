<?php
session_start();
// // Redirect to login page if not logged in
// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.html");
//     exit();
// }

// DB connection
include 'db_connect.php'; 

// Fetch services grouped by category
$service_data = [];
$sql = "SELECT category, name, price, description FROM services ORDER BY category, name";

$result = mysqli_query($conn, $sql);

$services_by_category = [];
while ($row = mysqli_fetch_assoc($result)) {
    $services_by_category[$row['category']][] = $row;
}

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $category = $row['category'];
        $service_data[$category][] = [
            'name' => $row['name'],
            'price' => $row['price']
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Services - Makeover Salon</title>
  <link rel="icon" type="image/x-icon" href="images/favicon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  
    <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="css/themify-icons.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/jquery.fancybox.min.css"> 

  <style>
   
  .service-item:hover {
    background-color: #f8f9fa;
    box-shadow: 0 0 10px rgba(39, 38, 38, 0.05);
    transition: all 0.3s ease;
  }
</style>

  
</head>
<body>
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
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-center">
            <li class="nav-item"><a class="nav-link px-3" href="index.php#banner">Home</a></li>
            <li class="nav-item"><a class="nav-link px-3" href="index.php#about">About</a></li>
            <li class="nav-item"><a class="nav-link px-3" href="our_work.php">Our work</a></li>
            <li class="nav-item"><a class="nav-link px-3" href="services.php">Services</a></li>
            <li class="nav-item"><a class="nav-link px-3" href="index.php#contact">Contact</a></li>
            <?php if(isset($_SESSION['user_id'])): ?>
              <li class="nav-item d-lg-none">
                <span class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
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

          <div class="d-none d-lg-flex gap-2 ms-lg-3">
            <?php if(isset($_SESSION['user_id'])): ?>
              <span class="navbar-text me-3">
                Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>
              </span>
              <span class="nav-item">
              <a class="nav-link" href="user_dashboard.php">Dashboard</a>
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
  <main class="container py-5">
  <div class="container mt-5">
    <h1 class="mb-4">Our Services</h1>

    <?php foreach ($services_by_category as $category => $services): ?>
      <div class="mb-5">
        <h3 class="mb-3"><?= htmlspecialchars($category) ?></h3>

        <?php foreach ($services as $service): ?>
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-2 p-3 mb-2 rounded-3 shadow-sm border bg-light service-item">
            <div class="flex-grow-1">
              <h5 class="mb-1 text-primary">
                <i class="bi bi-scissors"></i> <?= htmlspecialchars($service['name']) ?>
              </h5>
              <p class="mb-1 text-muted"><?= htmlspecialchars($service['description']) ?></p>
              <span class="fw-semibold"><i class="bi bi-currency-rupee"></i> <?= $service['price'] ?></span>
            </div>
            <div>
              <a href="appointment.php?service=<?= urlencode($service['name']) ?>" class="btn btn-success btn-sm">
                Book Now
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</main>


  <footer class="footer bg-dark text-light py-4" id="contact">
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
