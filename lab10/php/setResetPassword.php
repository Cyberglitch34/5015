<?php
    session_start();
    $_SESSION["RegState"] = 4; // Set for reset of password
    header("location:../index.php");
    exit();
?>