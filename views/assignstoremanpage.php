<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Assign Storeman</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/assignstoremanpgstyle.css">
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
                    $activePg = 'stores';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <main class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-user"></i>
                            Assign Storeman
                        </h1>
                    </div>
                    <div id="messageContainer" class="message">
                    </div>
                    <div class="assignment-form">
                        <form action="../controllers/assignstoremanformValidater.php" name="assignstoremanform" method="POST">
                            <div class="form-group">
                                <label for="storeName">Store:</label>
                                <input name="store" type="text" id="storeName" value="" >
                            </div>
                            <div class="form-group">
                                <label for="location">Location:</label>
                                <input name="location" type="text" id="location" value="" >
                            </div>

                            <div class="form-group">
                                <label for="stoneman">Select Storeman:</label>
                                <select name="storeman" id="stoneman">
                                    <option value="">-- Select a Storeman --</option>
                                    <option value="Abel">Abel</option>
                                    <option value="Hanan">Hanan</option>
                                    <option value="Kewser">Kewser</option>
                                </select>
                            </div>

                            <div class="form-actions">
                                <button type="button" id="cancelBtn" class="btn btn-secondary" onclick="window.location.href='managestorespage.php'">Cancel</button>
                                <button type="submit" id="assignBtn" class="btn btn-primary" type="submit">Assign</button>
                            </div>
                        </form>
                    </div>
                </main>
                
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

        </div>
    </body>
</html>