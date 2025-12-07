<?php
    session_start();
    require_once("config.php");

    $Email = $_POST["inputEmail"];
    $Password = md5($_POST["inputPassword"]);
    $RememberMe = $_POST["rememberMe"];
    print "Email=($Email) password($Password) rememberMe($RememberMe) <br>";
     // reCaptcha
     $recaptchaResponse = $_POST['g-recaptcha-response'];
     $recaptchaSecret = RECAPTCHASECRET; // Defined in config.php
 
     // Validate with Google's reCAPTCHA API
     $recaptchaUrl = 'https://www.google.com/recaptcha/api/siteverify';
     $response = file_get_contents($recaptchaUrl . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaResponse);
     $responseKeys = json_decode($response, true);
     
     if (!$responseKeys['success']) {
         $_SESSION["Message"] = "reCAPTCHA verification failed. $responseKeys. $response";
         header("location:../index.php");
         exit();
     }
 



    // Connect to DB
    $con = mysqli_connect(SERVER,USER,PASSWORD,DATABASE);
    if (!$con) {
        $_SESSION["RegState"] = -1;
        $_SESSION["Message"] = "Connection failed: ".mysqli.error($con);
        header("location:../index.php");
        exit();
    }
    print "DB connection.<br>";

    // Build a "select"
    $query = "SELECT * FROM Users WHERE Email='$Email' and Password='$Password'";
    $result = mysqli_query($con, $query);
    if (!$result){
        $_SESSION["RegState"] = -2;
        $_SESSION["Message"] = "Login query failed: ".mysqli_error($con);
        header("location:../index.php");
        exit();
    }
    $rows = mysqli_num_rows($result);
    if ($rows != 1) {
        $_SESSION["RegState"] = 0;
        $_SESSION["Message"] = "Either email or password not match ".mysqli_error($con);
        header("location:../index.php");
        exit();
    } 
    // We have one row held in $result
    $data = mysqli_fetch_assoc($result);

    if (isset($_POST["remeberMe"])){ // Setup variables and Session Cookie
        $_SESSION["UID"] = $data["ID"];
        $_SESSION["Email"] = $data["Email"];
        $_SESSION["Acode"] = $data["Acode"];
    } else unset ($_SESSION["UID"]);
    $_SESSION["RegState"] = 4; // You are logged in.
	$_SESSION["Message"] = "Welcome to my final project.";
    header("location:../dashboard.php");
    exit();
?>