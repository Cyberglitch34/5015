<?php

session_start();
require_once("config.php");

// Extract Email and Acode from the GET request
$Email = $_GET["Email"];
$Acode = $_GET["Acode"];

// Establish database connection
$con = mysqli_connect(SERVER, USER, PASSWORD, DATABASE);

// Check if the connection failed
if (!$con) {
    $_SESSION["RegState"] = -3;
    $_SESSION["Message"] = "Database access failure: " . mysqli_error($con);
    header("Location: ../index.php");
    exit();
}

// Build the SQL query to find the user with the given Email and Acode
$query = "SELECT * FROM Users WHERE Email='$Email' AND Acode='$Acode'";
$status = mysqli_query($con, $query);
// Check if the query was successful
if (!$status) {
    // Query execution failed
    $_SESSION["RegState"] = -4;
    $_SESSION["Message"] = "Database query failed: " . mysqli_error($con);
    header("Location: ../index.php");
    exit(); 
}
$rows = mysqli_num_rows($status);
if ($rows != 1) {
        $_SESSION["RegState"] = -3;
        $_SESSION["Message"] = "Email Authentication Failed.";
        header("Location: ../index.php");
        exit();
    } 
	
// Successful authentication
$_SESSION["Email"]=$Email; // Save Email for set password use
$_SESSION["RegState"] = 3;
header("Location: ../index.php"); // Redirect to a password reset page 
exit();
?>
