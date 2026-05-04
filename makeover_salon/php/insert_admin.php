<?php
$conn = new mysqli("localhost", "root", "", "makeover_salon");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = 'admin';
$password = password_hash('admin123', PASSWORD_DEFAULT); // Secure hash

$sql = "INSERT INTO admins (username, password) VALUES ('$username', '$password')";
if ($conn->query($sql) === TRUE) {
    echo "✅ Admin inserted successfully.";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>

