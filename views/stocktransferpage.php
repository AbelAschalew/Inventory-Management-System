<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Stock Transfer</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/stocktransferpgstyle.css">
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
                    $activePg = 'stocktransfer';
                    require '../templates/sidebarnavtemplate.php';
                ?>
        
                <div class="main-content">
                    <main class="main-form">
                        <div class="headera">
                            <h1 class="page-title">
                                <i class="fas fa-exchange-alt"></i>
                                Transfer Stock Between Stores
                            </h1>
                        </div>
                        <div class="form-container">
                            <form action="../controllers/stocktransferformValidater.php" class="transfer-form" name="stocktransferform" method="POST">
                                <div class="form-group">
                                    <label for="item" class="required">Select Item</label>
                                    <select name="item" id="item" required>
                                        <option value="">-- Select an item --</option>
                                        <option value="item1">Item 1</option>
                                        <option value="item2">Item 2</option>
                                        <option value="item3">Item 3</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="fromStore" class="required">From Store</label>
                                    <select name="fromstore" id="fromStore" required>
                                        <option value="">-- Select source store --</option>
                                        <option value="store1">Store 1</option>
                                        <option value="store2">Store 2</option>
                                        <option value="store3">Store 3</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="toStore" class="required">To Store</label>
                                    <select name="tostore" id="toStore" required>
                                        <option value="">-- Select destination store --</option>
                                        <option value="store1">Store 1</option>
                                        <option value="store2">Store 2</option>
                                        <option value="store3">Store 3</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="quantity" class="required">Quantity to Transfer</label>
                                    <input name="quantity" type="number" id="quantity" min="1" required>
                                </div>
                                
                                <div class="form-group">
                                    <label for="transferDate">Date of Transfer</label>
                                    <input name="date" type="date" id="transferDate">
                                </div>
                                
                                <div class="form-group">
                                    <label for="reference">Transfer Reference No.</label>
                                    <input name="reference" type="text" id="reference">
                                </div>
                                
                                <div class="form-group">
                                    <label for="remarks">Remarks/Notes</label>
                                    <textarea name="remark" id="remarks"></textarea>
                                </div>
                                
                                <div class="button-group">
                                    <button type="submit" class="btn-primary">Transfer Stock</button>
                                    <button type="reset" class="btn-reset">Reset</button>
                                </div>
                            </form>
                        </div>
                    </main>
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

        </div>
    </body>
</html>