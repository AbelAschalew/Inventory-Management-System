<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Register Item</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/itemregistrationpgstyle.css">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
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
                    $activePg = 'items';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <main class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-box"></i>
                            Register New Item
                        </h1>
                    </div>
                    
                    <form action="../controllers/itemregistrationformValidater.php" class="item-form" name="itemregistrationform" method="POST">
                        <div class="form-group">
                            <label for="item-name">Item Name</label>
                            <input type="text" id="item-name" name="itemname" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="category">Select Category</label>
                                <select name="category" id="category" required>
                                    <option id="catCaption" value="">Choose category</option>
                                    <?php
                                        include '../models/CategoryClass.php';
                                        $catResult = CategoryClass::fetchCategoryList();
                                        if ($catResult == null) {
                                            echo "<script>";
                                                echo "var catcap = document.getElementById('catCaption');";
                                                echo "catcap.innerHTML = 'No Categories Found';";
                                            echo "</script>";
                                        } else {
                                            while ($row = $catResult->fetch_assoc()) {
                                                echo "<option value='".$row['categoryid']."'>".$row['categoryname']."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="unit">Select Unit</label>
                                <select name="unit" id="unit" required>
                                    <option id="untCaption" value="">Choose unit</option>
                                    <?php
                                        include '../models/UnitofmeasurementClass.php';
                                        $untResult = UnitofmeasurementClass::fetchUnitList();
                                        if ($untResult == null) {
                                            echo "<script>";
                                                echo "var untcap = document.getElementById('untCaption');";
                                                echo "untcap.innerHTML='No Units Found';";
                                            echo "</script>";
                                        } else {
                                            while ($row = $untResult->fetch_assoc()) {
                                                echo "<option value='".$row['unitid']."'>".$row['unitname']."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Item Description (Optional)</label>
                            <textarea name="description" id="description" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="reorder-level">Minimum Reorder Level</label>
                            <input name="reorderlevel" type="number" id="reorder-level" min="0" required>
                        </div>
                        
                        <div class="form-actions">
                            <button onclick="window.location.href='itemmanagementpage.php'" type="button" class="btn reset-btn">Cancel</button>
                            <button type="submit" class="btn submit-btn">Submit</button>
                        </div>
                    </form>
                </main>
                <div>
                    <div class="feedbackMessage" id="fdbkMessage1">
                        Item Added Successfully!!
                    </div>
                    <div class="feedbackMessage" id="fdbkMessage2">
                        Itemname Already Exist!!
                    </div>
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

            <?php
                    if (isset($_SESSION['addnewitemAction'])) {
                        if ($_SESSION['addnewitemAction'] == "OK") {
                            echo "<script>";
                                echo "var feedbackMessage = document.getElementById('fdbkMessage1');";
                                echo "feedbackMessage.style.display = 'block';";
                                echo "feedbackMessage.style.backgroundColor = 'green';";
                                echo "setTimeout(hideMessage,5000);";
                                echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                            echo "</script>";
                        } else if ($_SESSION['addnewitemAction'] == "NOT") {
                            echo "<script>";
                                echo "var feedbackMessage = document.getElementById('fdbkMessage2');";
                                echo "feedbackMessage.style.display = 'block';";
                                echo "feedbackMessage.style.backgroundColor = 'red';";
                                echo "setTimeout(hideMessage,5000);";
                                echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                            echo "</script>";
                        }
                        $_SESSION['addnewitemAction'] = null;
                    }
                ?>

        </div>
    </body>
</html>