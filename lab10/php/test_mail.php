<?php
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Set up PHP Mailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../../PHPMailer/src/Exception.php';
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';

try {
    // Create a new PHPMailer instance
    $mail = new PHPMailer(true);
    
    // SMTP configuration
    $mail->SMTPDebug = 2; // Debug level (0 = off, 1 = client messages, 2 = client and server messages)
    $mail->IsSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "nguyenwinmedia@gmail.com"; // Your Gmail address
    $mail->Password = 'lxha vvvx bhqn jmpz';  // Your app-specific password
    $mail->SMTPSecure = "ssl";
    $mail->Port = 465;
    $mail->SMTPKeepAlive = true;
    $mail->Mailer = "smtp";

    // Set sender and recipient details
    $mail->setFrom("nguyenwinmedia@gmail.com", "Myra Nguyen");
    $mail->addReplyTo("tug59843@temple.edu", "Myra Nguyen");
    $mail->addAddress("michaelmolina0702@gmail.com", "Test User");

    // Email content
    $mail->Subject = "Test Email";
    $mail->Body = "This is a test email sent from your PHPMailer script.";

    // Send the email
    if ($mail->send()) {
        echo "Test email sent successfully!";
    } else {
        echo "Failed to send test email.";
    }
} catch (Exception $e) {
    echo "Mailer Error: " . $e->getMessage();
}
?>
