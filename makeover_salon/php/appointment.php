<?php
session_start();
// Redirect to login page if not logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.html");
  exit();
}
// Connect to DB
include 'db_connect.php'; // make sure this file has $conn = mysqli_connect(...);

// Fetch services grouped by category
$service_options = [];
$sql = "SELECT category, name, price FROM services ORDER BY category, name";
$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $category = $row['category'];
        $name = $row['name'];
        $price = $row['price'];
        $service_options[$category][] = ['name' => $name, 'price' => $price];
    }
}
// $selected_services = isset($_GET['service']) ? [$_GET['service']] : [];
$selected_services = isset($_GET['service']) ? [urldecode($_GET['service'])] : [];

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Appointment - Makeover Salon</title>
  <link rel="icon" type="image/x-icon" href="images/favicon.png">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <link rel="stylesheet" href="css/style.css">
  <!-- jQuery (for AJAX) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    .select2-container--default .select2-selection--multiple {
      height: auto;
      min-height: 38px;
    }
  </style>
</head>

<body>
      <!-- Navbar -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top py-2">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="<?php echo isset($_SESSION['user_id']) ? 'index.php' : 'index.html'; ?>">
            <i class='bx bxs-spa me-2 fs-4'></i> Makeover Beauty Salon
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
                    aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <!-- Always show Home -->
                <li class="nav-item">
                <a class="nav-link" href="<?php echo isset($_SESSION['user_id']) ? 'index.php' : 'index.html'; ?>">Home</a>
                </li>
                <!-- Show Login only if not logged in -->
                <?php if(!isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="login.html">Login</a>
                </li>
                <?php endif; ?>
            </ul>
            </div>
        </div>
        </nav>
    </header>

  <!-- Main Appointment Form -->
  <main class="pt-5">
    <div class="container py-5">
      <h2 class="text-center mb-4">Make an Appointment</h2>
      <form action="booking.php" method="POST" id="appointmentForm">
        <div class="row g-3">
          <!-- Auto-fill name if logged in -->
          <div class="col-md-6">
            <input type="text" class="form-control" name="name" placeholder="Name" required
              value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
          </div>
          <!-- Auto-fill email if logged in -->
          <div class="col-md-6">
            <input type="email" class="form-control" name="email" placeholder="Email address" required
              value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
          </div>
          <!-- Services Selection Dropdown -->
        <label for="service">Select Your Services</label>
        <select id="service" name="service[]" class="form-select" multiple required>
                <?php foreach ($service_options as $category => $services): ?>
                    <optgroup label="<?= htmlspecialchars($category) ?>">
                    <?php foreach ($services as $service): ?>
                        <option value="<?= htmlspecialchars($service['name']) ?>"
                                data-price="<?= $service['price'] ?>"
                                <?= in_array($service['name'], $selected_services) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($service['name']) ?>
                        </option>

                    <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
        </select>
        
            <div id="priceList" class="mt-3"></div>
        <div class="fw-bold mt-2">Total: ₹<span id="totalPrice">0</span></div>
        <input type="hidden" name="total_price" id="total_price_input">
        <div class="col-md-6">
            <input type="tel" class="form-control" name="phone" placeholder="Phone number"
                    pattern="\d{10}" maxlength="10" minlength="10" required
                    title="Please enter a 10-digit phone number">
            </div>
          <!-- Date Picker (no past dates allowed) -->
          <div class="col-md-6">
            <input type="date" class="form-control" name="date" required
              min="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">
          </div>

          <!-- Time Picker (AM/PM format with fallback) -->
          <div class="col-md-6">
            <select class="form-select" name="time" required>
            <option value="" disabled selected>Select Time</option>
          <?php
           for ($h = 9; $h <= 20; $h++) { // 9 AM to 8 PM
            for ($m = 0; $m < 60; $m++)  {
           $time24 = sprintf('%02d:%s', $h, $m);
           $time12 = date("g:i A", strtotime($time24));
           echo "<option value=\"$time24\">$time12</option>";
          }
        }
        ?>
            </select> 
          </div>

          <div class="col-12">
            <textarea class="form-control" name="notes" rows="4" placeholder="Your notes"></textarea>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-primary">Make an Appointment</button>
          </div>
        </div>
      </form>
    </div>
  </main>
  <!-- Modal for displaying appointment response -->
  <div class="modal fade" id="responseModal" tabindex="-1" aria-labelledby="responseModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="responseModalLabel">Appointment Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="responseMessage">
          <!-- The response message from booking.php will be injected here -->
        </div>
        <!-- <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div> -->
      </div>
    </div>
  </div>
  <!-- Footer -->
  <!-- <footer class="footer bg-dark text-light py-4">
    <div class="container text-center">
      <a href="<?php echo isset($_SESSION['user_id']) ? 'index.php' : 'index.html'; ?>" class="d-inline-block mb-2">
        <img src="images/beauty.png" alt="Logo" class="img-fluid" style="max-width: 100px;">
      </a>
      <p class="mb-0">&copy; COPYRIGHT 2025 ALL RIGHTS RESERVED.</p>
    </div>
  </footer> -->
  <footer class="footer bg-dark text-light py-4" id="contact">
    <div class="container text-center">
      <a href="index.php" class="d-inline-block mb-2">
        <img src="images/beauty.png" alt="Logo" class="img-fluid" style="max-width: 100px;">
      </a>
      <nav class="mb-2">
        <a href="#banner" class="text-light me-3">Home</a>
        <a href="#about" class="text-light me-3">About</a>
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

  <!-- JS scripts -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

  <!-- AJAX script to handle appointment form submission -->
  <script>
    $(document).ready(function(){
      $("#appointmentForm").submit(function(e){
        e.preventDefault(); // Prevent the default form submission
        $.ajax({
          type: "POST",
          url: $(this).attr("action"),
          data: $(this).serialize(),
          success: function(response){
            var res = response.trim();
            // Show the response inside the modal
            $("#responseMessage").html(res);
            var responseModal = new bootstrap.Modal(document.getElementById('responseModal'));
            responseModal.show();
            // If appointment is booked successfully, assume booking.php returns "success"
            if(res === "Appointment booked successfully!"){
              $("#responseMessage").html("Appointment booked successfully! Redirecting to home page...");
              setTimeout(function(){
                window.location.href = "index.php"; // Redirect to home page
              }, 3000); // 3 seconds delay
            }
          },
          error: function(xhr, status, error){
            $("#responseMessage").html("An error occurred: " + error);
            var responseModal = new bootstrap.Modal(document.getElementById('responseModal'));
            responseModal.show();
          }
        });
      });
    });
  </script>
<script>
  $(document).ready(function() {
    $('#service').select2({
      placeholder: "Select your services",
      width: '100%'
    });
  });
</script>
  <script>
    $(document).ready(function () {
      $('#service').select2({
        placeholder: "Select your services",
        width: '100%'
      });

      $('#service').on('change', function () {
        let total = 0;
        let priceListHtml = '';

        $('#service option:selected').each(function () {
          let name = $(this).text();
          let price = parseFloat($(this).data('price'));
          total += price;
          priceListHtml += `<div>${name} - ₹${price}</div>`;
        });

        $('#priceList').html(priceListHtml);
        $('#totalPrice').text(total.toFixed(2));
        $('#total_price_input').val(total.toFixed(2));
      });
        $('#service').trigger('change');
    });
  </script>
  <script>
  document.querySelector('input[name="phone"]').addEventListener('input', function (e) {
    this.value = this.value.replace(/\D/g, ''); // remove non-digit characters
  });
</script>
</body>
</html>
