<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

require('db_connect.php');
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Retrieve form data
$user_id = $_SESSION['user_id'];
$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];
$date    = $_POST['date'];
$time    = $_POST['time'];
$notes   = $_POST['notes'];
$total_price = $_POST['total_price'];

// Convert services array to string
$services = isset($_POST['service']) && is_array($_POST['service']) ? implode(', ', $_POST['service']) : '';

$stmt = $conn->prepare("INSERT INTO appointments (user_id, name, email, service, phone, appointment_date, appointment_time, notes, total_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isssssssd", $user_id, $name, $email, $services, $phone, $date, $time, $notes, $total_price);

if ($stmt->execute()) {
    // Email confirmation using PHPMailer
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Your SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'sakshisalokhe94@gmail.com'; // Your email
        $mail->Password   = 'fojz gmza kfxf cfge';   // App password or real password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('sakshisalokhe94@gmail.com', 'Makeover Beauty Salon');
        $mail->addAddress($email, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Appointment Confirmation - Makeover Salon';
        $mail->Body    = "
            <h3>Hi $name,</h3>
            <p>Thank you for booking your appointment with Makeover Beauty Salon.</p>
            <h4>Your Appointment Details:</h4>
            <ul>
                <li><strong>Date:</strong> $date</li>
                <li><strong>Time:</strong> $time</li>
                <li><strong>Service(s):</strong> $services</li>
                <li><strong>Total Price:</strong> ₹$total_price</li>
                <li><strong>Notes:</strong> $notes</li>
            </ul>
            <p>We look forward to seeing you!</p>
        ";

        $mail->send();
        echo "Appointment booked and confirmation email sent!";
    } catch (Exception $e) {
        echo "Appointment booked, but email could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Error booking appointment: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
