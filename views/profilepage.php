<?php
    require '../models/UserClass.php';

    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Profile Page</title>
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
                <h2><i class="fas fa-user"></i> My Profile</h2>
                <a class="backto-link" href="admindashboardpage.php"> [Back to Dashboard]</a>
                <ul>
                    <li><strong>Full Name:</strong> <?php echo $_SESSION['loggedInUser']->getFirstname()." ".$_SESSION['loggedInUser']->getMiddlename()." ".$_SESSION['loggedInUser']->getLastname(); ?></li>
                    <li><strong>Username:</strong> <?php echo $_SESSION['loggedInUser']->getUsername(); ?></li>
                    <li><strong>Role:</strong> <?php $role; if($_SESSION['loggedInUser']->getRoleID()==1){$role="Admin";}else{$role="Storeman";} echo $role; ?></li>
                    <li><strong>Email:</strong> <?php echo $_SESSION['loggedInUser']->getEmail(); ?></li>
                    <li><strong>Phone:</strong> <?php echo $_SESSION['loggedInUser']->getPhone(); ?></li>
                </ul>
                <div class="actions">
                    <button class="btn" onclick="window.location.href='changepasswordpage.php'">Change Password</button>
                    <button class="btn" onclick="window.location.href='editinfopage.php'">Edit Info</button>
                </div>
            </div>

        </div>
    </body>
</html>