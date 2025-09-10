<?php
    require '../models/UserClass.php';

    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Change Password</title>
        <link rel="stylesheet" href="../public/css/profilepswdinfopgsstyle.css">
        <link rel="stylesheet" href="../libraries/fontawsome/css/all.min.css">
        <link rel="icon" type="icon-x/image" href="../public/images/favicon.png">
        <style>
            .permissionMessage {
                display: none;
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background-color: #4CAF50;
                color: red;
                padding: 20px;
                border-radius: 5px;
                z-index: 1000;
                text-align: center;
                font-weight: bolder;
            }
            .tologin {
                background: dodgerblue;
                padding: 5px 10px;
                margin-top:5px;
                font-weight: bolder;
                color: red;
                border-radius: 5px;
                cursor: pointer;
            }
            .Error-message {
                background-color: #ffebee;
                color: #c62828;
                padding: 12px 15px;
                border-radius: 4px;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 10px;
                border-left: 4px solid #c62828;
            }
        </style>
    </head>
    <body>

        <div id="perMessage" class="permissionMessage">
            NO PERMISSION!
            <br>
            <button class="tologin" onclick="window.location.href='loginpage.php'">Go To Login</button>
        </div>

        <div id="allCont">

            <?php
                if (!isset($_SESSION['allow'])) {
                    echo "<script>";
                        echo "var container = document.getElementById('allCont');";
                        echo "container.style.display='none';";
                        echo "var perMessage = document.getElementById('perMessage');";
                        echo "perMessage.style.display='block';";
                    echo "</script>";
                }
            ?>

            <div class="profile-container">
                <h2><i class="fas fa-key"></i> Password</h2>
                <a class="backto-link" href="admindashboardpage.php">[Back to Dashboard]</a>
                <form action="../controllers/changepasswordformValidater.php" name="changepasswordform" method="POST" id="changePasswordForm">
                    <div class="form-group">
                        <label for="currentPassword">Current Password:</label>
                        <input name="currentpassword" type="password" id="currentPassword" required>
                    </div>
                    <div class="form-group">
                        <label for="newPassword">New Password:</label>
                        <input name="newpassword" type="password" id="newPassword" required>
                    </div>
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password:</label>
                        <input name="confirmpassword" type="password" id="confirmPassword" required>
                    </div>
                    <div class="Error-message" id="errorMessageCont" style="color: red; display: none;">
                        <i class="fas fa-exclamation-circle" id="symb"></i>
                        <span id="errorText"></span>
                    </div>
                    <?php
                        if (isset($_SESSION['changePswdFeedback'])) {
                            if ($_SESSION['changePswdFeedback'] == "INVALID") {
                                echo "<script>";
                                    echo "var errormessageCont = document.getElementById('errorMessageCont');";
                                    echo "var errorText = document.getElementById('errorText');";
                                    echo "errormessageCont.style.display='block';";
                                    echo "errorText.innerHTML='Current Password Incorrect!!';";
                                echo "</script>";
                            } else if ($_SESSION['changePswdFeedback'] == "SUCCESS") {
                                echo "<script>";
                                    echo "var errormessageCont = document.getElementById('errorMessageCont');";
                                    echo "var errorText = document.getElementById('errorText');";
                                    echo "var symb = document.getElementById('symb');";
                                    echo "errormessageCont.style.display='block';";
                                    echo "symb.classList.add('fas', 'fa-check-circle');";
                                    echo "symb.style.color='green';";
                                    echo "errorText.style.color='green';";
                                    echo "errormessageCont.style.background='#b6e4b6ff';";
                                    echo "errormessageCont.style.borderLeft='4px solid darkgreen';";
                                    echo "errorText.innerHTML='Password Successfully Changed!!';";
                                    echo "setTimeout(hideFeedback,10000);";
                                    echo "function hideFeedback() {errormessageCont.style.display='none';};";
                                echo "</script>";
                            } else {
                                echo "<script>";
                                    echo "var errormessageCont = document.getElementById('errorMessageCont');";
                                    echo "var errorText = document.getElementById('errorText');";
                                    echo "errormessageCont.style.display='block';";
                                    echo "errorText.innerHTML='Database Error Occured!!';";
                                echo "</script>";
                            }
                        } 

                        unset($_SESSION['changePswdFeedback']);
                        
                    ?>
                    <div class="actions">
                        <button id="update-password-btn" class="btn" type="submit">Update Password</button>
                        <button class="btn" type="button" onclick="window.location.href='profilepage.php'">Cancel</button>
                    </div>
                </form>
            </div>
            <script src="../public/js/changepasswordformScript.js"></script>

        </div>
    </body>
</html>