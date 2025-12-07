<?php
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    session_start();
    require_once("config.php");

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

    require '../../PHPMailer/src/Exception.php';
    require '../../PHPMailer/src/PHPMailer.php';
    require '../../PHPMailer/src/SMTP.php';
        
    // Build the PHPMailer object:
    $mail = new PHPMailer(true);

    // get web data
    $Email = $_GET["resetEmail"];
    $_SESSION["Email"] = $Email;
    $con = mysqli_connect(SERVER, USER, PASSWORD, DATABASE);
    if (!$con) {
        $_SESSION["RegState"] = -1;
        $_SESSION["Message"] = "Database connection failed: " . mysqli_connect_error();
        header("location:../index.php");
        exit();
    }
    print "Database connected.<br>";
    
    // Build the Insert query
    $query = "UPDATE Users SET Password='' WHERE Email = '$Email'"; // Blank out password
    $result = mysqli_query($con, $query);
    if (!$result) {
        $_SESSION["RegState"] = -2; 
        $_SESSION["Message"] = "Registration insert failed: " . mysqli_error($con);
        header("location:../index.php");
        exit();
    }
    $_SESSION["RegState"] = 0; 
    print "Password has been reset. Ready to send email.<br>";

    // Get Acode
    $query = "SELECT Acode FROM Users WHERE Email = '$Email'";
    $result = mysqli_query($con, $query);

    if (!$result) {
        $_SESSION["RegState"] = -2; // Error
        $_SESSION["Message"] = "Registration Acode fetch failed: " . mysqli_error($con);
        header("location:../index.php");
        exit();
    }

    // Check if exactly one row is returned
    if (mysqli_num_rows($result) != 1) {
        $_SESSION["RegState"] = -5;
        $_SESSION["Message"] = "Acode not found for the provided Email.";
        header("location:../index.php");
        exit();
    }

    // We have one row, fetch the data
    $data = mysqli_fetch_assoc($result);
    $_SESSION["Acode"] = $data["Acode"];
    $Acode = $_SESSION["Acode"]; 

    try { 
        $mail->SMTPDebug = 2; // Wants to see all errors
        $mail->IsSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = "nguyenwinmedia@gmail.com";  // Use your email
        $mail->Password = 'lxha vvvx bhqn jmpz';      // Use your app-specific password
        $mail->SMTPSecure = "ssl";
        $mail->Port = 465;
        $mail->SMTPKeepAlive = true;
        $mail->Mailer = "smtp";
        $mail->setFrom("tug59843@temple.edu", "Myra Nguyen");
        $mail->addReplyTo("tug59843@temple.edu", "Myra Nguyen");
        $mail->addAddress($Email);
        $mail->Subject = "Password Reset Request";
        $msg = "Please click the link to reset your password: 
                http://cis-linux2.temple.edu/~tug59843/5015/lab10/php/authenticate.php?Email=$Email&Acode=$Acode";
        $mail->Body = $msg;
        $mail->send();
        print "Email sent...<br>";
        $_SESSION["RegState"] = 0; // Reset to login as email will have the link
        $_SESSION["Message"] = "Email sent. Please use link to reset password.";
        header("location:../index.php");
        exit();
    } catch (phpmailerException $e) {
        $_SESSION["Message"] = "Mailer error: " . $e->errorMessage();    
        $_SESSION["RegState"] = -4; // Error
        print "Mail send failed: " . $e->errorMessage();        
    }
    print "Message = [" . $_SESSION["Message"] . "] <br>";
    header("location:../index.php");
    exit();
?>
