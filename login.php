<?php include('server.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Campus Canteen Login</title>
    <link rel="stylesheet" href="style.css">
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
 <!-- RIGHT SIDE -->
   
        <div class="brand">
            <div class="logo-box">
<img src="logo.png" class="logo" alt="Canteen Logo">
   
</div>
            <h3>Campus Canteen</h3>
        </div>

        <h2>Welcome back!</h2>
        <p class="subtitle">Enter your credentials to access your account</p>

        <?php include('errors.php'); ?>

        <form method="post" action="login.php">

            <label>Username</label>
            <input type="text" name="username" placeholder="Enter your username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <div class="forgot">
                <a href="#">Forgot password?</a>
            </div>

            <button type="submit" name="login_user">Sign In →</button>

        </form>

        <div class="signup">
            Not a member yet? <a href="register.php">Sign up</a>
        </div>

        <div class="terms">
            By continuing, you agree to our
            Terms of Service & Privacy Policy
        </div>

    </div>

</div>

</body>
</html>
