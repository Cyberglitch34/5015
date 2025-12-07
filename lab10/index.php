<?php
session_start();
include_once("php/config.php");
if (!isset($_SESSION["RegState"])) $_SESSION["RegState"] = 0;
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Myra Nguyen based on Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Jekyll v3.8.5">
    <title>Lab10: Secure Web Service I</title>
    <link rel="canonical" href="https://getbootstrap.com/docs/4.3/examples/sign-in/">
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
        user-select: none;
      }
      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>
    <!-- Custom styles for this template -->
    <link href="css/signin.css" rel="stylesheet">
    <link href="css/passcheck.css" rel="stylesheet">
   
  
    <!-- jQuery and Bootstrap scripts -->
    <script src="js/jquery-3.3.1.slim.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="js/passwordscheck.js"></script>
    <script>
       function onSubmit(token) {
         document.getElementById("demo-form").submit();
       }
     </script>
  </head>
  <body class="text-center">
<?php
if ($_SESSION["RegState"] <= 0) {
?>
    <!-- Login Form -->
    <form id="loginForm" class="form-signin" action="php/login.php" method="POST">
      <img class="mb-4" src="images/bootstrap-solid.svg" alt="" width="72" height="72">
      <h1 class="h3 mb-3 font-weight-normal">CIS5015 Project</h1>
      <label for="inputEmail" class="sr-only">Email address</label>
      <input type="email" name="inputEmail" class="form-control" placeholder="Email address" required autofocus>
      <label for="inputPassword" class="sr-only">Password</label>
      <input type="password" name="inputPassword" class="form-control" placeholder="Password" required>
      <div class="checkbox mb-3">
        <label>
          <input type="checkbox" name="rememberMe" value="remember-me"> Remember me
        </label>
      </div>
        <!-- Google reCAPTCHA -->
      <div class="g-recaptcha" data-sitekey="<?php echo RECAPTCHASITEKEY; ?>"></div>
      <button class="btn btn-lg btn-primary btn-block" type="submit">Sign in</button>
      <div class="alert alert-info mt-5" id="MessageBox">
        <?php
        print $_SESSION["Message"];
        $_SESSION["Message"] = "";
        ?>
      </div>
      <br>
      <a href="php/setRegister.php">Register</a> | <a href="php/setResetPassword.php">Forgot Password?</a>
      <p class="mt-5 mb-3 text-muted">&copy; 2017-2019</p>
    </form>
<?php
}
if ($_SESSION["RegState"] == 1) {
?>
    <!-- Register Form -->
    <form id="registerForm" class="form-signin" action="php/register.php" method="GET">
      <img class="mb-4" src="images/bootstrap-solid.svg" alt="" width="72" height="72">
      <h1 class="h3 mb-3 font-weight-normal">CIS5015 Project</h1>
      <label for="inputFirstName" class="sr-only">First Name</label>
      <input type="text" name="inputFirstName" class="form-control" placeholder="First Name" required autofocus>
      <label for="inputLastName" class="sr-only">Last Name</label>
      <input type="text" name="inputLastName" class="form-control" placeholder="Last Name" required>
      <label for="inputEmail" class="sr-only">Email address</label>
      <input type="email" name="inputEmail" class="form-control" placeholder="Email address" required>
      <button class="btn btn-lg btn-primary btn-block" style="margin-top: 10px;" type="submit">Register</button>
      <!-- Show session message in registration form -->
      <div class="alert alert-info mt-5" id="RMessageBox">
        <?php
        print $_SESSION["Message"];
        $_SESSION["Message"] = "";
        ?>
      </div>
      <br>
      <button type="button" style="background-color: green; color: white; border: none; padding: 10px 20px; border-radius: 5px;" onclick="location.href='php/return.php'">Return</button>
      <p class="mt-5 mb-3 text-muted">&copy; 2017-2019</p>
    </form>
<?php
}
if ($_SESSION["RegState"] == 3) {
?>
    <!-- Set Password Form -->
    <form id="setPasswordForm" class="form-signin" action="php/setPassword.php" method="POST">
    <img class="mb-4" src="images/bootstrap-solid.svg" alt="" width="72" height="72">
    <h1 class="h3 mb-3 font-weight-normal">CIS5015 Project</h1>
    <div class="form-floating">
          <label for="newPassword" class="sr-only">
            Password
          </label>
          <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="Password">&nbsp;&nbsp;
          <span id="result"></span>
        </div>
    <button class="btn btn-lg btn-primary btn-block" type="submit">Set Password</button>
  
    <div class="alert alert-info mt-5" id="SPMessageBox">
        <?php
        print $_SESSION["Message"];
        $_SESSION["Message"] = "";
        ?>
    </div>
    <p class="mt-5 mb-3 text-muted">&copy; 2017-2019</p>
</form>
<?php
}
if ($_SESSION["RegState"] == 4) { // Reset password
?>
  <!-- Reset Password Form -->
  <form id="resetPasswordForm" class="form-signin" action="php/resetPassword.php" method="GET">
  <img class="mb-4" src="images/bootstrap-solid.svg" alt="" width="72" height="72">
    <h1 class="h3 mb-3 fw-normal">CIS5015 Project</h1>
    <div class="form-floating">
      <input type="email" class="form-control" id="resetEmail" name="resetEmail" placeholder="name@example.com" required autofocus>
      <label for="resetEmail" class="sr-only">Email Address</label>
    </div>
    <button class="btn btn-lg btn-primary btn-block w-100 py-2" style="margin-top: 10px;" type="submit">Send Reset Link</button>
    <div class="alert alert-info mt-2" id="MessageBox">
      <?php
      print $_SESSION["Message"];
      $_SESSION["Message"] = "";
      ?>
    </div>
    <button type="button" style="background-color: green; color: white; border: none; padding: 10px 20px; border-radius: 5px;" onclick="location.href='php/return.php'">Return</button>
    <p class="mt-5 mb-3 text-muted">&copy; 2024</p>
  </form>
<?php
}
?>
</body>
</html>
