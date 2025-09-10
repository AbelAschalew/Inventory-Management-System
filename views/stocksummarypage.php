<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Stock Summary</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/stocksummarypgstyle.css">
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
            
            <div class="container">
                <div class="stock-summary-section">
                    
                    <h1>STOCK SUMMARY</h1>
                    <a href="reportspage.php" class="back-btn">[Back to report]</a>
                    
                    <div class="search-filter-bar">
                        <input type="text" placeholder="Search Item/Store..." class="search-input">
                        <select class="filter-select">
                            <option value="">Filter</option>
                            <option value="all">All Items</option>
                            <option value="low">Low Stock</option>
                            <option value="high">High Stock</option>
                            <option value="store">By Store</option>
                        </select>
                        
                        <select class="export-select">
                            <option value="">Export</option>
                            <option value="csv">CSV</option>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>
                    
                    <div class="stocksummary-table-container">
                        <?php
                            include '../models/ItemClass.php';
                            include '../models/UnitofmeasurementClass.php';
                            include '../models/StockBalanceClass.php';
                            include '../models/StoreClass.php';
                            include '../models/StockTransactionClass.php';
                            $page = isset($_GET['stksumpage']) ? (int)$_GET['stksumpage'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $stkitems = ItemClass::fetchItemsTable($offset, $limit);
                            $totalstkitems = ItemClass::getTotalItems();
                            $totalpages = ceil($totalstkitems / $limit);
                        ?>
                        <table class="stock-table">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Unit</th>
                                    <th>Total Qty</th>
                                    <th>In Stock</th>
                                    <th>Store Name</th>
                                    <th>Total Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($stkitems);
                                    for ($i=0; $i<$length; $i++) {
                                        $stkitem = $stkitems[$i];
                                        echo "<tr>";
                                            echo "<td>".$stkitem->getItemname()."</td>";
                                            echo "<td>".UnitofmeasurementClass::fetchUnitnameByID($stkitem->getUnitofmeasurementID())."</td>";
                                            if (StockTransactionClass::getTotalQtySumByItemID($stkitem->getItemID()) == null) {
                                                echo "<td>0</td>";
                                            } else {
                                                echo "<td>".StockTransactionClass::getTotalQtySumByItemID($stkitem->getItemID())."</td>";
                                            }
                                            //echo "<td>".StockTransactionClass::getTotalQtySumByItemID($stkitem->getItemID())."</td>";
                                            echo "<td>".StockBalanceClass::fetchQuantityByID($stkitem->getItemID())."</td>";
                                            echo "<td>".StoreClass::fetchStorenameByID(StockBalanceClass::fetchStoreIDbyItemID($stkitem->getItemID()))."</td>";
                                            echo "<td>".StockBalanceClass::fetchTotalpriceByItemID($stkitem->getItemID())."</td>";
                                        echo "</tr>";
                                    }
                                ?>
                                <!-- <tr>
                                    <td>Steel Rod</td>
                                    <td>Pcs</td>
                                    <td>1,200</td>
                                    <td>1000</td>
                                    <td>Main Store</td>
                                    <td><button class="details-btn">Details</button></td>
                                </tr>
                                <tr>
                                    <td>Clement 50kg</td>
                                    <td>bag</td>
                                    <td>3,500</td>
                                    <td>3100</td>
                                    <td>Store B</td>
                                    <td><button class="details-btn">Details</button></td>
                                </tr>
                                <tr>
                                    <td>Paint-Red</td>
                                    <td>Ltr</td>
                                    <td>800</td>
                                    <td>600</td>
                                    <td>Store C</td>
                                    <td><button class="details-btn">Details</button></td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                    <div class="pagination-bar">
                        <div class="total-items">➤ Total Items: 87</div>
                        <div class="mycont">
                        <button class="previous-btn"> <i class="fas fa-chevron-left"></i></button>
                        <button class="next-btn"> <i class="fas fa-chevron-right"></i></button>
                        </div>
                </div>
                <br>     
                </div>
            </div>

        </div>
    </body>
</html>