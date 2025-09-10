<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Create New Category</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/createitemcategorypgstyle.css">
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
                    $activePg = 'categories';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <main class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-tags"></i>
                            Create Item Category
                        </h1>
                    </div>
                    <form action="../controllers/createitemcategoryformValidater.php" method="POST" name="createitemcategoryform" class="category-form">
                        <div class="form-group">
                            <label for="category-name">Category Name</label>
                            <input name="categoryname" type="text" id="category-name" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description (Optional)</label>
                            <textarea name="description" id="description" rows="3"></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" onclick="window.location.href='categorymanagementpage.php'" class="btn reset-btn">Cancel</button>
                            <button type="submit" class="btn submit-btn">Submit</button>
                        </div>
                    </form>
                </main>
                <div>
                    <div class="feedbackMessage" id="fdbkMessage1">
                        Category Created Successfully!!
                    </div>
                    <div class="feedbackMessage" id="fdbkMessage2">
                        Category Name Already Exist!!
                    </div>
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

            <?php
                if (isset($_SESSION['addnewcategoryAction'])) {
                    if ($_SESSION['addnewcategoryAction'] == "OK") {
                        echo "<script>";
                            echo "var feedbackMessage = document.getElementById('fdbkMessage1');";
                            echo "feedbackMessage.style.display = 'block';";
                            echo "feedbackMessage.style.backgroundColor = 'green';";
                            echo "setTimeout(hideMessage,5000);";
                            echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                        echo "</script>";
                    } else if ($_SESSION['addnewcategoryAction'] == "NOT") {
                        echo "<script>";
                            echo "var feedbackMessage = document.getElementById('fdbkMessage2');";
                            echo "feedbackMessage.style.display = 'block';";
                            echo "feedbackMessage.style.backgroundColor = 'red';";
                            echo "setTimeout(hideMessage,5000);";
                            echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                        echo "</script>";
                    }
                    $_SESSION['addnewcategoryAction'] = null;
                }
            ?>

        </div>
    </body>
</html>