<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reorder Report</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/reorderreportpgstyle.css">
        <!-- Font Awesome for icons -->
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
                    <h1>REORDER REPORT</h1>
                    <a class="back-btn" href="reportspage.php">[Back to Report]</a>
                    <div class="filter-section">
                        <div class="filter-group">
                            <label for="store">Stover:</label>
                            <select id="store">
                                <option>All Stores</option>
                                <option>main store</option>
                                <option>Store A</option>
                                <option>Store B</option>
                                <option>Store C</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="category">Category:</label>
                            <select id="category">
                                <option>All Categories</option>
                                <option>Construction</option>
                                <option>Finishing</option>
                                <option>Structural</option>
                                <option>Raw Material</option>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label for="date">Date:</label>
                            <input type="date" id="date" value="2025-07-06">
                        </div>
                        
                        <button class="btn btn-generate">+ Generate Report</button>
                    </div>
                    
                    <div class="stocksummary-table-container">
                        <?php
                            include '../models/ItemClass.php';
                            include '../models/CategoryClass.php';
                            include '../models/UnitofmeasurementClass.php';
                            include '../models/StockBalanceClass.php';
                            $page = isset($_GET['rdritmpage']) ? (int)$_GET['rdritmpage'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $rdritems = ItemClass::fetchItemsTable($offset, $limit);
                            $totalrdritems = ItemClass::getTotalItems();
                            $totalpages = ceil($totalrdritems / $limit);
                        ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Category</th>
                                    <th>Unit</th>
                                    <th>Current Stock</th>
                                    <th>Reorder Level</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($rdritems);
                                    for ($i=0; $i<$length; $i++) {
                                        $rdritem = $rdritems[$i];
                                        echo "<tr>";
                                            echo "<td>".$rdritem->getItemname()."</td>";
                                            echo "<td>".CategoryClass::fetchCategorynameByID($rdritem->getCategoryID())."</td>";
                                            echo "<td>".UnitofmeasurementClass::fetchUnitnameByID($rdritem->getUnitofmeasurementID())."</td>";
                                            echo "<td>".StockBalanceClass::fetchQuantityByID($rdritem->getItemID())."</td>";
                                            echo "<td>".$rdritem->getReorderlevel()."</td>";
                                            $currentquantity = StockBalanceClass::fetchQuantityByID($rdritem->getItemID());
                                            $reorderlevel = $rdritem->getReorderlevel();
                                            $status;
                                            if ($currentquantity == 0) {
                                                $status = "Out of Show";
                                            }else if ($currentquantity <= ($reorderlevel/2)) {
                                                $status = "Critical";
                                            } else if ($currentquantity < $reorderlevel) {
                                                $status = "Low Stock";
                                            } else {
                                                $status = "Sufficient";
                                            }
                                            echo "<td>".$status."</td>";
                                        echo "</tr>";
                                    }
                                ?>
                                <!-- <tr>
                                    <td>ITM-001</td>
                                    <td>Cement 50Kg</td>
                                    <td>Construction</td>
                                    <td>45</td>
                                    <td>50</td>
                                    <td class="status-out">low stock</td>
                                </tr>
                                <tr>
                                    <td>ITM-002</td>
                                    <td>Paint-Red 11</td>
                                    <td>Finishing</td>
                                    <td>10</td>
                                    <td>20</td>
                                    <td class="status-critical">Critical</td>
                                </tr>
                                <tr>
                                    <td>ITM-003</td>
                                    <td>Steel Red 12mm</td>
                                    <td>Structural</td>
                                    <td>60</td>
                                    <td>75</td>
                                    <td class="status-out">low stock</td>
                                </tr>
                                <tr>
                                    <td>ITM-004</td>
                                    <td>Sand-Fine</td>
                                    <td>Raw Material</td>
                                    <td>0</td>
                                    <td>80</td>
                                    <td class="status-out">Out of Show</td>
                                </tr> -->
                            </tbody>
                        </table>
                    </div>
                    <div class="summary">➔ Total: 4 items below reorder level</div>
                    
                    <select class="export-select">
                                <option value="">Export</option>
                                <option value="csv">CSV</option>
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                            </select>
                    <div class="action-buttons">
                        <a href="createnewrequisitionpage.php" class="action-btn">➔ Create Purchase Request</a>
                </div>
            </div>

        </div>
    </body>
</html>