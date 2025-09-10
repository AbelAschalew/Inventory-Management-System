<?php
    include '../models/UserClass.php';

    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Info</title>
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
                <h2><i class="fas fa-pen"></i> Personal Info</h2>
                <a class="backto-link" href="admindashboardpage.php">[Back to Dashboard]</a>
                <form action="../controllers/editinfoformValidater.php" id="editinfoform" method="POST" name="editinfoform">
                    <div class="form-group">
                        <label for="fullName">Full Name:</label>
                        <input type="text" id="fullName" name="fullname" placeholder="<?php echo $_SESSION['loggedInUser']->getFirstname()." ".$_SESSION['loggedInUser']->getMiddlename()." ".$_SESSION['loggedInUser']->getLastname(); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username:</label>
                        <input type="text" id="username" name="username" placeholder="<?php echo $_SESSION['loggedInUser']->getUsername() ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" placeholder="<?php echo $_SESSION['loggedInUser']->getEmail(); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone" placeholder="<?php echo $_SESSION['loggedInUser']->getPhone(); ?>" required>
                    </div>
                    <div class="Error-message" id="errorMessageCont" style="color: red; display: none;">
                        <i class="fas fa-exclamation-circle" id="symb"></i>
                        <span id="errorText"></span>
                    </div>
                    <?php
                        if (isset($_SESSION['editInfoFeedback'])) {
                            if ($_SESSION['editInfoFeedback'] == "SUCCESS") {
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
                                    echo "errorText.innerHTML='Info Successfully Edited!!';";
                                    echo "setTimeout(hideFeedback,10000);";
                                    echo "function hideFeedback() {errormessageCont.style.display='none';};";
                                echo "</script>";
                            } else {
                                echo "<script>";
                                    echo "var errormessageCont = document.getElementById('errorMessageCont');";
                                    echo "var errorText = document.getElementById('errorText');";
                                    echo "errormessageCont.style.display='block';";
                                    echo "errorText.innerHTML='Failed to Edit Info!!';";
                                echo "</script>";
                            }
                        }
                        $_SESSION['editInfoFeedback'] = null;
                    ?>
                    <div class="actions">
                        <button class="btn" type="submit">Save Changes</button>
                        <button class="btn" type="button" onclick="window.location.href='profilepage.php'">Cancel</button>
                    </div>
                </form>
            </div>
            <script src=""></script>

        </div>
    </body>
</html>