<?php
session_start();
require('db_connect.php');

// Get form data
$email    = $_POST['email'];
$password = $_POST['password'];


// Prepare a statement to get the user record
$stmt = $conn->prepare("SELECT id, password, name, email FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    // Verify password
    if (password_verify($password, $user['password'])) {
        // Store user data in session variables
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        echo "Login successful.";
    } else {
        echo "Error: Invalid password.";
    }
} else {
    echo "Error: No user found with that email.";
}

$stmt->close();
$conn->close();
?>
