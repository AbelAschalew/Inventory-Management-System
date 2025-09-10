<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Alerts & Notifications</title>
        <link rel="icon" type="icon-x/image" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/alertsnotificationspgstyle.css">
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
                <h1>Notifications & Alerts</h1>
                <a class="back-btn" href="admindashboardpage.php">[back to Dashboard]</a>
                <div class="filter-section">
                    <label>Filter by:</label>
                    <select id="filterType">
                        <option value="all">All</option>
                        <option value="date">Date</option>
                        <option value="item">Item</option>
                        <option value="type">Type</option>
                    </select>
                    <input type="date" id="filterDate">
                    <input type="text" id="filterItem" placeholder="Item">
                    <button onclick="applyFilter()">Apply Filter</button>
                </div>
                <table id="alertsTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Alert Type</th>
                            <th>Item</th>
                            <th>Qty Left</th>
                            <th>Reorder Point</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2025-07-04</td>
                            <td>Out of Stock</td>
                            <td>Steel Rod 12mm</td>
                            <td>0</td>
                            <td>20</td>
                        </tr>
                        <tr>
                            <td>2025-07-04</td>
                            <td>Low Stock</td>
                            <td>Cement OPC</td>
                            <td>5</td>
                            <td>10</td>
                        </tr>
                        <tr>
                            <td>2025-07-05</td>
                            <td>Low Stock</td>
                            <td>Sand</td>
                            <td>6</td>
                            <td>10</td>
                        </tr>
                        <tr>
                            <td>2025-07-05</td>
                            <td>Low Stock</td>
                            <td>PVC Pipe 4"</td>
                            <td>8</td>
                            <td>15</td>
                        </tr>
                    </tbody>
                </table>
                <div class="actions">
                    <button>Export Report</button>
                    <button>Mark All as Read</button>
                </div>
            </div>
            <script src=""></script>
        </div>
    </body>
</html>