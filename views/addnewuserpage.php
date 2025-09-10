<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add New User</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/addnewuserpgstyle.css">
        <link rel="stylesheet" href="../libraries/fontawsome/css/all.min.css">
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
            
            <?php
                require '../templates/mainheadertemplate.php';
            ?>

            <div class="container">

                <?php
                    $activePg = 'users';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-users"></i>
                            Add New User
                        </h1>
                    </div>
                    <div class="form-container">
                        <form action="../controllers/addnewuserformValidater.php" id="userForm" method="POST" name="addnewuserform">
                            <div class="form-group">
                                <label for="fullName">Full Name</label>
                                <input type="text" id="fullName" name="fullName" required>
                                <div id="fullNameError" class="error-message"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="username">Username(Unique)</label>
                                <input type="text" id="username" name="username" required>
                                <div id="usernameError" class="error-message"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email (Optional)</label>
                                <input type="email" id="email" name="email">
                                <div id="emailError" class="error-message"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" required>
                                <div id="passwordError" class="error-message"></div>
                                <div id="passwordStrength" class="password-strength"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirmPassword">Confirm Password</label>
                                <input type="password" id="confirmPassword" name="confirmPassword" required>
                                <div id="confirmPasswordError" class="error-message"></div>
                            </div>

                            <div class="form-group">
                                <label for="phoneNumber">Phone Number</label>
                                <input type="tel" pattern="^0[97][0-9]{8}$" id="phoneNumber" name="phoneNumber" required>
                                <div id="confirmPasswordError" class="error-message"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="recoveryKeyword">Recovery Keyword</label>
                                <input type="text" id="recoveryKeyword" name="recoveryKeyword" required>
                                <div id="recoveryKeywordError" class="error-message"></div>
                            </div>
                            
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select id="role" name="role" required>
                                    <option value="">Select a role</option>
                                    <option value="admin">Admin</option>
                                    <option value="storeman">Storeman</option>
                                    <!--<option value="user">Standard User</option>-->
                                </select>
                                <div id="roleError" class="error-message"></div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="button" class="btn btn-secondary" id="cancelBtn" onclick="window.location.href='systemuserspage.php'">Cancel</button>
                                <button type="submit" class="btn btn-primary" id="saveBtn">Save User</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div>
                    <div class="feedbackMessage" id="fdbkMessage1">
                        User Added Successfully!!
                    </div>
                    <div class="feedbackMessage" id="fdbkMessage2">
                        Username Already Exist!!
                    </div>
                </div>
            </div>
            
            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

                <?php
                    if (isset($_SESSION['addnewuserAction'])) {
                        if ($_SESSION['addnewuserAction'] == "OK") {
                            echo "<script>";
                                echo "var feedbackMessage = document.getElementById('fdbkMessage1');";
                                echo "feedbackMessage.style.display = 'block';";
                                echo "feedbackMessage.style.backgroundColor = 'green';";
                                echo "setTimeout(hideMessage,5000);";
                                echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                            echo "</script>";
                        } else if ($_SESSION['addnewuserAction'] == "NOT") {
                            echo "<script>";
                                echo "var feedbackMessage = document.getElementById('fdbkMessage2');";
                                echo "feedbackMessage.style.display = 'block';";
                                echo "feedbackMessage.style.backgroundColor = 'red';";
                                echo "setTimeout(hideMessage,5000);";
                                echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                            echo "</script>";
                        }
                        $_SESSION['addnewuserAction'] = null;
                    }
                ?>
        </div>
    </body>
</html>