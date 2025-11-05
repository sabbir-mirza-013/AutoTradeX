<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>AutotradeX</title>
        <link rel = "stylesheet" href = "style.css">
    </head>
    <body>
        <div class="container">
            <div class="login-container">
                <div class="login-box">
                    <h1>AutotradeX</h1>
                    <form class="form-signup" action="includes/signup.inc.php" method="post">
                        <div class="textbox">
                            <input type="text" placeholder="Username" name="uid" required>
                        </div>
                        <div class="textbox">
                            <input type="text" placeholder="email" name="mail" required>
                        </div>
                        <div class="textbox">
                            <input type="password" placeholder="password" name="pwd" required>
                        </div>
                        <div class="textbox">
                            <input type="password" placeholder="passwordRepeat" name="pwd-repeat" required>
                        </div>
                        <button class="btn" type="submit" name ="signup-submit">SignUp</button>
                    </form>
                    <h3><a href="login.php"><span>Go Back to Log in!!!</span></a></h3>"
                </div>
            </div>
        </div>
    </body>
</html>
