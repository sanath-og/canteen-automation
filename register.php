<?php include('server.php') ?>
<!DOCTYPE html>
<html>
<head>
  <title>Registration system PHP and MySQL</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <div class="container">

    <!-- LEFT SIDE -->
    <div class="left">
        <h1>Fresh & Delicious</h1>
        <p>
            Order your favorite meals from our canteen.<br>
            Quick, easy, and always fresh.
        </p>
    </div>
 <div class="right">

        <div class="brand">
            <div class="logo"></div>
            <h3>Campus Canteen</h3>
        </div>

        <h2>Welcome back!</h2>
        <p class="subtitle">Enter your credentials to access your account</p>

  <form method="post" action="register.php">
  	<?php include('errors.php'); ?>
  	<div class="input-group">
  	  <label>Username</label>
  	  <input type="text" name="username" value="<?php echo $username; ?>">
  	</div>
  	<div class="input-group">
  	  <label>Email</label>
  	  <input type="email" name="email" value="<?php echo $email; ?>">
  	</div>
  	<div class="input-group">
  	  <label>Password</label>
  	  <input type="password" name="password_1">
  	</div>
  	<div class="input-group">
  	  <label>Confirm password</label>
  	  <input type="password" name="password_2">
  	</div>
  	<div class="input-group">
  	  <button type="submit" class="btn" name="reg_user">Register</button>
  	</div>
  	<p>
  		Already have a account? <a href="login.php">Sign in</a>
  	</p>
  </form>
<div class="terms">
            By continuing, you agree to our
            Terms of Service & Privacy Policy
        </div>

</body>
</html>