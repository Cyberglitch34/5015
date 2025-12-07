<?php
session_start();
$Email = $_POST["inputEmail"];
$Password = md5($_POST["inputPassword"]);
$RememberMe = $_POST["rememberMe"];

// Print the email, password, and remember-me details
print "Email=($Email) password=($Password) rememberMe=($RememberMe) <br>";

// Message to tell users to wait and not close the page
print "<br><strong>Please wait 3 seconds. Redirecting to dashboard.html... Do not close this page.</strong>";

// Wait 3 seconds to show the messages, then redirect
header("Refresh: 3; url=https://cis-linux2.temple.edu/~tug59843/5015/lab9/dashboard.html");
exit();
?>
