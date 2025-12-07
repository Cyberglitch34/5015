<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once("config.php");
// Set up PHP Mailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require '../../PHPMailer/src/Exception.php';
require '../../PHPMailer/src/PHPMailer.php';
require '../../PHPMailer/src/SMTP.php';

// Get web data
$FirstName = $_GET["inputFirstName"];
$LastName = $_GET["inputLastName"];
$Email = $_GET["inputEmail"];
print "Webdata ($Email) ($FirstName) ($LastName) <br>";

$con = mysqli_connect(SERVER, USER, PASSWORD, DATABASE);
if (!$con) {
    $_SESSION["RegState"] = -1;
    $_SESSION["Message"] = "Database connection failed: " . mysqli_connect_error();
    header("Location:../index.php");
    exit();
}
print "Database connected <br>";

// Build Insert query
$Acode = rand();
$Rdatetime = date("Y-m-d h:i:s");
$query = "INSERT INTO Users (FirstName, LastName, Email, Acode, Rdatetime) VALUES ('$FirstName', '$LastName', '$Email', '$Acode', '$Rdatetime')";
$result = mysqli_query($con, $query);
if (!$result) {
    $_SESSION["RegState"] = -2;
    $_SESSION["Message"] = "Registration insert failed: " . mysqli_error($con);
    header("Location:../index.php");
    exit();
}

// Build PHP Mailer object
$mail = new PHPMailer(true);
try {
    $mail->SMTPDebug = 2;
    $mail->IsSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;
    $mail->Username = "nguyenwinmedia@gmail.com";
    $mail->Password = 'lxha vvvx bhqn jmpz';
    $mail->SMTPSecure = "ssl";
    $mail->Port = 465;
    $mail->SMTPKeepAlive = true;
    $mail->Mailer = "smtp";
    $mail->setFrom("tug59843@temple.edu", "Myra Nguyen");
    $mail->addReplyTo("tug59843@temple.edu", "Myra Nguyen");
    $mail->addAddress($Email, "$FirstName $LastName");
    $mail->Subject = "Welcome";
    $msg = "Please click the link to set up your personal password:
            http://cis-linux2.temple.edu/~tug59843/5015/lab10/php/authenticate.php?Email=$Email&Acode=$Acode";
    $mail->Body = $msg;
    $mail->send();
    print "Email sent...<br>";
    $_SESSION["RegState"] = 0;
    $_SESSION["Email"] = $Email; // Needed for set password
    $_SESSION["Message"] = "Email sent ($Email). Please click the email link to continue.";
} catch (phpmailerException $e) {
    $_SESSION["Message"] = "Mailer error: " . $e->errorMessage();    
    $_SESSION["RegState"] = -4;
    print "Mail send failed: " . $e->errorMessage();
}

header("Location:../index.php");
exit();
?>
