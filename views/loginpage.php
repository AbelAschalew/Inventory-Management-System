<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Secure Login | InventorySystem</title>
        <link rel="stylesheet" href="../libraries/fontawsome/css/all.min.css">
        <link rel="stylesheet" href="../public/css/loginpgstyle.css">
        <link rel="stylesheet" href="../public/css/headerNavFooterStyle.css">
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <style>
            .feedbackMessage {
                display: none;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: #4CAF50;
                color: white;
                padding: 20px;
                border-radius: 5px;
                z-index: 1000;
            }
        </style>
    </head>
    <body>
        <header>
            <div class="logo">Inventory<span>System</span></div>
            <button class="button" onclick="window.location.href='index.php'" >Back To Home</button>
        </header>

            <form action="../controllers/loginController.php" name="loginform" method="POST" id="loginForm" class="auth-form">
                <div class="centered-form-fields">
                <h1 class="form-title">login</h1><br>
                <div class="input-group">
                    <label for="username"><i class="fas fa-user"></i> Username/Email</label>
                    <input type="text" id="username" name="username" required autocomplete="username" placeholder="employee@company.com">
                </div>
                
                <div class="input-group">
                    <label for="password"><i class="fas fa-lock"></i> Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                        <button type="button" class="toggle-password" aria-label="Show password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
    <div class="error-message" id="errorMessage" style="display: none;">
        <i class="fas fa-exclamation-circle"></i>
        <span id="errorText">Incorrect username or password. Please try again.</span>
    </div>
                <div class="options-row">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Remember me
                    </label>
                    <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">
                    <i class="fas fa-log-in-alt"></i> LOG IN
                </button>

                <div class="social-login">
                    <p>Or sign in with:</p>
                    <div class="social-icons">
                        <a href="#" class="social-btn google"><i class="fab fa-google"></i></a>
                        <a href="#" class="social-btn microsoft"><i class="fab fa-microsoft"></i></a>
                        <a href="#" class="social-btn apple"><i class="fab fa-apple"></i></a>
                    </div>
                </div>

                <div class="register-link">
                    Don't have an account? <a href="register.php">Request access</a>
                </div>
            </form>

        
        </div>

        <div>
            <div class="feedbackMessage" id="fdbkMessage1">
                Login Successful!!
            </div>
            <div class="feedbackMessage" id="fdbkMessage2">
                Login Failed!!
            </div>
        </div>

        <!--<script src="loginpgscript.js"></script>-->

        <?php
            if (isset($_SESSION['userLoggedin'])) {
                if ($_SESSION['userLoggedin'] == "OK") {
                    echo "<script>";
                        echo "var feedbackMessage = document.getElementById('fdbkMessage1');";
                        echo "feedbackMessage.style.display = 'block';";
                        echo "feedbackMessage.style.backgroundColor = 'green';";
                        echo "setTimeout(hideMessage,5000);";
                        echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                    echo "</script>";
                } else if ($_SESSION['userLoggedin'] == "FALSE") {
                    echo "<script>";
                        echo "var feedbackMessage = document.getElementById('fdbkMessage2');";
                        echo "feedbackMessage.style.display = 'block';";
                        echo "feedbackMessage.style.backgroundColor = 'red';";
                        echo "setTimeout(hideMessage,5000);";
                        echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                    echo "</script>";
                }
                $_SESSION['userLoggedin'] = null;
            }
        ?>

    </body>
</html>