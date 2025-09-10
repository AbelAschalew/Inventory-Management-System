<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Stock In/Out Log</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/stockinoutlogpgstyle.css">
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
            .page-controls {
                margin-left: 200px;
            }
            .page-controls a {
                text-decoration: none;
                color: deepskyblue;
                margin-right: 15px;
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
                <div class="stock-log-container">
                <h1>STOCK IN/OUT LOG</h1>
                <a class="back-btn" href="reportspage.php">[Back to Report]</a>
                <div class="filter-controls">
                    <div class="date-range">
                        <span>Date:</span>
                        <input type="date" value="2025-07-01">
                        <span>To:</span>
                        <input type="date" value="2025-07-10">
                    </div><br>
                    
                    <div class="dropdown">
                        <span>Store:</span>
                        <select>
                            <option>All Stores</option>
                        </select>
                    </div><br>
                
                    
                    <div class="transaction-type">
                        <span>Transaction Type:</span>
                        <label><input type="checkbox" checked> Stock In</label>
                        <label><input type="checkbox" checked> Stock Out</label>
                        <label><input type="checkbox" checked>Both</label>
                    </div>
            
                    <select class="filter-select">
                            <option value="">Filter</option>
                            <option value="all">All Items</option>
                            <option value="low">Low Stock</option>
                            <option value="high">High Stock</option>
                            <option value="store">By Store</option>
                        </select>
                
                </div>
                <div class="log-table-container">
                    <?php
                        include '../models/StockTransactionClass.php';
                        include '../models/ItemClass.php';
                        include '../models/UnitofmeasurementClass.php';
                        include '../models/StoreClass.php';
                        include '../models/UserClass.php';
                        $page = isset($_GET['stractpage']) ? (int)$_GET['stractpage'] : 1;
                        $limit = 5;
                        $offset = ($page-1) * $limit;
                        $transactions = StockTransactionClass::fetchTransactionsTable($offset, $limit);
                        $totaltransactions = StockTransactionClass::getTotalTransactions();
                        $totalpages = ceil($totaltransactions / $limit);
                    ?>
                    <table class="stock-log-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Item Name</th>
                                <th>QTY</th>
                                <th>Unit</th>
                                <th>Store</th>
                                <th>By</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $length = count($transactions);
                                for ($i=0; $i<$length; $i++) {
                                    $transaction = $transactions[$i];
                                    echo "<tr>";
                                        echo "<td>".$transaction->getTransactiondatetime()."</td>";
                                        echo "<td>".$transaction->getTransactiontype()."</td>";
                                        echo "<td>".ItemClass::fetchItemnameByID($transaction->getItemID())."</td>";
                                        echo "<td>".$transaction->getQuantity()."</td>";
                                        echo "<td>".UnitofmeasurementClass::fetchUnitnameByID(ItemClass::fetchUnitIDbyItemID($transaction->getItemID()))."</td>";
                                        echo "<td>".StoreClass::fetchStorenameByID($transaction->getStoreID())."</td>";
                                        echo "<td>".UserClass::fetchUserFullnameByID($transaction->getUserID())."</td>";
                                    echo "</tr>";
                                }
                            ?>
                            
                        </tbody>
                    </table>
                    </div>
                
                    <div class="table-footer">
                        <div class="entries-info">
                            Total Entries: <?php echo $totaltransactions; ?>
                        </div>
                        <div class="page-controls">
                            <?php
                                echo "<a href='?stractpage=".($page-1)."' class='page-btn'>Previous</a>";
                                echo "<a href='?stractpage=".($page+1)."' class='page-btn'>Next</a>";
                                echo "<a href='?stractpage=$totalpages' class='page-btn'>Last</a>";
                            ?>
                        </div>
                        
                        <div class="action-buttons">
                            <button class="reset-btn">Reset</button>
                            <select class="export-select">
                                <option value="">Export</option>
                                <option value="csv">CSV</option>
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        
        </div>
    </body>
</html>