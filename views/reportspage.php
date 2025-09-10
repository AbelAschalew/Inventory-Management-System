<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Reports</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/reportspgstyle.css">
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
                    $activePg = 'reports';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <!-- Page Title -->
                    <div class="page-title"><i class="fas fa-file-alt"></i> <span>Reports</span></div>
                    
                    <!-- Common Reports Section -->
                    <div class="section">
                        <div class="section-title">Common Reports</div>
                        <div class="report-buttons">
                            <button class="report-btn" onclick="window.location.href='stocksummarypage.php'"><span class="plus">+</span>Stock Summary Page</button>
                            <button class="report-btn" onclick="window.location.href='movementhistorypage.php'"><span class="plus">+</span>Movement History Page</button>
                            <button class="report-btn" onclick="window.location.href='reorderreportpage.php'"><span class="plus">+</span>Reorder Report Page</button>
                            <button class="report-btn" onclick="window.location.href='stockinoutlogpage.php'"><span class="plus">+</span>Stock In/Out Log</button>
                        </div>
                    </div>
                    
                    <!-- Custom Report Section -->
                    <div class="section">
                        <div class="section-title">Custom Report</div>
                        <div class="form-group">
                            <label for="report-type">Report Type:</label>
                            <select id="report-type">
                                <option>Stock Report</option>
                                <option>Movement Report</option>
                                <option>Inventory Audit</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date Range:</label>
                            <div class="date-range">
                                <span>From:</span>
                                <input type="date">
                                <span>To:</span>
                                <input type="date">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="store">Store:</label>
                            <select id="store">
                                <option>All Stores</option>
                                <option>Main Store</option>
                                <option>Warehouse</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="category">Category:</label>
                            <select id="category">
                                <option>All Categories</option>
                                <option>Electronics</option>
                                <option>Furniture</option>
                            </select>
                        </div>
                        <button class="generate-btn">Generate Report</button>
                    </div>
                    
                    <!-- Record History Section -->
                    <div class="section">
                        <div class="section-title">Report History</div>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Report Title</th>
                                    <th>Type</th>
                                    <th>Date Range</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Monthly Stock-In</td>
                                    <td>Stock-In</td>
                                    <td>Jan 1 - Jan 31</td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Category Usage Status</td>
                                    <td>Requisition</td>
                                    <td>Mar 1 - Mar 31</td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Stock Transfer Log</td>
                                    <td>Transfer</td>
                                    <td>Feb 1 - Feb 28</td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Stock Balance Report</td>
                                    <td>Stock Status</td>
                                    <td>Apr 1 - Apr 30</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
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