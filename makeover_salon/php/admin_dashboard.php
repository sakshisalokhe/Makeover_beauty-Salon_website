<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "makeover_salon");

// Get all users
$users = $conn->query("SELECT * FROM users");

// Get all appointments
$appointments = $conn->query("SELECT * FROM appointments");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Admin Panel</a>
    <div class="d-flex ms-auto">
      <a href="admin_logout.php" class="btn btn-danger">Logout</a>&nbsp;&nbsp;
      <a href="report.php" class="btn btn-info">View Monthly Reports</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h2>Admin Dashboard</h2>

    <h4>Users</h4>
    <table class="table table-bordered">
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Created At</th></tr>
        <?php while ($user = $users->fetch_assoc()): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['created_at'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>

    <h4>Appointments</h4>
    <table class="table table-bordered">
        <tr><th>ID</th><th>Name</th><th>Service</th><th>Date</th><th>Time</th><th>Phone</th><th>Notes</th></tr>
        <?php while ($appt = $appointments->fetch_assoc()): ?>
            <tr>
                <td><?= $appt['id'] ?></td>
                <td><?= $appt['name'] ?></td>
                <td><?= $appt['service'] ?></td>
                <td><?= $appt['appointment_date'] ?></td>
                <td><?= $appt['appointment_time'] ?></td>
                <td><?= $appt['phone'] ?></td>
                <td><?= $appt['notes'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
