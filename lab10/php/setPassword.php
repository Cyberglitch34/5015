<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once("config.php");

if (!isset($_SESSION["Email"])) {
    // If Email is not set in the session, redirect with an error message
    $_SESSION["RegState"] = -1;
    $_SESSION["Message"] = "Session expired. Please log in again.";
    header("Location: ../index.php");
    exit();
}

$Password = md5($_POST["newPassword"]);
$con = mysqli_connect(SERVER, USER, PASSWORD, DATABASE);

if (!$con) {
    $_SESSION["RegState"] = -1;
    $_SESSION["Message"] = "Connection failed: " . mysqli_connect_error();
    header("Location: ../index.php");
    exit();
}

// Create the update query
$query = "UPDATE Users SET Password = '$Password' WHERE Email = '" . $_SESSION["Email"] . "';";
$result = mysqli_query($con, $query);

if (!$result) {
    $_SESSION["RegState"] = -2;
    $_SESSION["Message"] = "Password update failure: " . mysqli_error($con);
    header("Location: ../index.php");
    exit();
}
    $_SESSION["RegState"] = 0;
    $_SESSION["Message"] = "Password set. Please log in.";
    // Redirect to the login page (index.php)
    header("Location: ../index.php");
    exit();
?>
