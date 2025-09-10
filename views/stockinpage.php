<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Record Stock In</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/stockinpgstyle.css">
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
            .table-container {
                background-color: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
                margin-bottom: 25px;
                overflow-x: auto;
            }
            .items-table {
                border-collapse: collapse;
                min-width: 400px;
                width: 400px;
            }
            
            .items-table th {
                background-color: #f8fafc;
                padding: 16px 20px;
                text-align: left;
                font-weight: 600;
                color: var(--secondary);
                border-bottom: 2px solid var(--border);
            }
            .items-table td {
                padding: 14px 20px;
                border-bottom: 1px solid var(--border);
            }

            .items-table tr:last-child td {
                border-bottom: none;
            }

            .items-table tr:hover {
                background-color: #f8fafc;
            }

            #mainCont2 {
                width: 450px;
                max-width: 450px;
            }
            .pagination {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 15px 20px;
                background-color: white;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            .page-controls {
                display: flex;
                gap: 8px;
            }
            .page-controls a {
                text-decoration: none;
                color: deepskyblue;
            }
            .page-controls a:hover {
                color: dodgerblue;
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
                    $activePg = 'stockin';
                    require '../templates/sidebarnavtemplate.php';
                ?>
                
                
                <main class="main-content">
                    <div class="headera">
                            <h1 class="page-title">
                                <i class="fas fa-arrow-down"></i>
                                Record Stock In
                            </h1>
                    </div>
                        
                        <form action="../controllers/stockinformValidater.php" id="stockInForm" class="stock-form" name="stockinform" method="POST">
                            <div class="form-group">
                                <label for="item">Enter Item Name <span class="required">*</span></label>
                                <input type="text" id="item" name="itemname" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="store">Select Store <span class="required">*</span></label>
                                <select id="store" name="store" required>
                                    <option id="strCaption" value="">-- Select Store --</option>
                                    <?php
                                        include '../models/StoreClass.php';
                                        $strResult = StoreClass::fetchStoreList();
                                        if ($strResult == null) {
                                            echo "<script>";
                                                echo "var strcap = document.getElementById('strCaption');";
                                                echo "strcap.innerHTML = 'No Stores Found';";
                                            echo "</script>";
                                        } else {
                                            while ($row = $strResult->fetch_assoc()) {
                                                echo "<option value='".$row['storeid']."'>".$row['storename']."</option>";
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="singleprice">Single Unit Price <span class="required">*</span></label>
                                <input type="text" id="singleprice" name="singleprice" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="quantity">Quantity Received <span class="required">*</span></label>
                                <input type="text" id="quantity" name="quantity" required min="1">
                            </div>
                            
                            <!-- <div class="form-group">
                                <label for="date">Date Received</label>
                                <input type="date" id="date" name="date">
                            </div> -->
                            
                            <div class="form-group">
                                <label for="reference">Reference No./Supplier (optional)</label>
                                <input type="text" id="reference" name="reference">
                            </div>
                            
                            <div class="form-group">
                                <label for="remarks">Description / Remarks (optional)</label>
                                <textarea id="remarks" name="remarks" rows="3"></textarea>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn-primary">Submit Entry</button>
                                <button type="reset" class="btn-secondary">Reset</button>
                            </div>
                        </form>
                        
                        <div id="message" class="message-area"></div>
                </main>
                <main class="main-content" id="mainCont2">
                    <div class="headera">
                            <h1 class="page-title">
                                <i class="fas fa-box"></i>
                                Items List
                            </h1>
                    </div>
                    <div class="table-container">
                        <?php
                            include '../models/UnitofmeasurementClass.php';
                            include '../models/CategoryClass.php';
                            include '../models/ItemClass.php';
                            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $items = ItemClass::fetchItemsTable($offset, $limit);
                            $totalitems = ItemClass::getTotalItems();
                            $totalpages = ceil ($totalitems / $limit);
                        ?>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Unit</th>
                                    <th>Average Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($items);
                                    for ($i=0; $i<$length; $i++) {
                                        $item = $items[$i];
                                        echo "<tr>";
                                            echo "<td>".$item->getItemname()."</td>";
                                            echo "<td>".UnitofmeasurementClass::fetchUnitnameByID($item->getUnitofmeasurementID())."</td>";
                                            echo "<td>".$item->getItemaverageprice()."</td>";
                                        echo "</tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                        <div class="pagination">
                            <div class="page-controls">
                                <?php
                                    if ($page > 1) {
                                        echo "<a href='?page=".($page-1)."' class='page-btn'>Previous</a>";
                                    }
                                    if ($page < $totalpages) {
                                        echo "<a href='?page=".($page+1)."' class='page-btn'>Next</a>";
                                    }
                                ?>
                            </div>
                        </div>
                    </div>
                    
                </main>
                <div>
                    <div class="feedbackMessage" id="fdbkMessage1">
                        Stockin Performed Successfully!!
                    </div>
                    <div class="feedbackMessage" id="fdbkMessage2">
                        Invalid Item Name!!
                    </div>
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

            <?php
                if (isset($_SESSION['newstockinAction'])) {
                    if ($_SESSION['newstockinAction'] == "OK") {
                        echo "<script>";
                            echo "var feedbackMessage = document.getElementById('fdbkMessage1');";
                            echo "feedbackMessage.style.display = 'block';";
                            echo "feedbackMessage.style.backgroundColor = 'green';";
                            echo "setTimeout(hideMessage,5000);";
                            echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                        echo "</script>";
                    } else if ($_SESSION['newstockinAction'] == "INVALID") {
                        echo "<script>";
                            echo "var feedbackMessage = document.getElementById('fdbkMessage2');";
                            echo "feedbackMessage.style.display = 'block';";
                            echo "feedbackMessage.style.backgroundColor = 'red';";
                            echo "setTimeout(hideMessage,5000);";
                            echo "function hideMessage () {feedbackMessage.style.display = 'none';};";
                        echo "</script>";
                    }
                    $_SESSION['newstockinAction'] = null;
                }
            ?>

        </div>
    </body>
</html>