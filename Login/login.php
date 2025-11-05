<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutotradeX</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="login-box">
                <h1>AutotradeX</h1>
                    <form action="includes/login.inc.php" method="post">
                    <div class="textbox">
                        <input type="text" placeholder="Username" name="username" required>
                    </div>
                    <div class="textbox">
                        <input type="password" placeholder="Password" name="password" required>
                    </div>
                    <button class="btn" type="submit" name="login-submit">Login</button>
                    </form>
                    <a href="signup.php">Don't have an account? <span>Register here</span></a>"
            </div>
        </div>
    </div>
</body>
</html>


