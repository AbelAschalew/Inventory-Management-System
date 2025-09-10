
<?php
    require '../models/UserClass.php';

    session_start();

    //require '../models/UserClass.php';
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Dashboard</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/admindashboardpgstyle.css">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/notificationbellpanelstyle.css">
        <link rel="stylesheet" href="../libraries/fontawsome/css/all.min.css">
        <link rel="stylesheet" href="../public/css/admindashboardnewStyle.css">
        <meta http-equiv="refresh" content="10">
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
                require '../templates/dashboardheadertemplate.php';
            ?>

            <div class="container">
                

                <?php
                    $activePg = 'dashboard';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <h1> <i class="fa-solid fa-tachometer-alt"></i> Welcome,  <?php $role; if ($_SESSION['loggedInUser']->getRoleID()==1) {$role="Admin";} else{$role="Storeman";} echo "$role (".$_SESSION['loggedInUser']->getFirstname()." ".$_SESSION['loggedInUser']->getMiddlename().")" ?></h1>
                    <div class="content-panel">
                        <!-- Profile Section -->

                        <div class="alert warning">
                            <div>
                            <strong>System Alerts:</strong> 12 Items below reorder point (<a href="#"
                                style="color: white; text-decoration: underline;">View Report</a>),
                            5 Acquisition requests pending approval
                            </div>
                            <i class="fas fa-times close"></i>
                        </div>

                        <div class="stats-container">
                            <div class="stat-card">
                            <h3>Total Items Balance</h3>
                            <div class="value">
                                <?php
                                    include '../models/StockBalanceClass.php';
                                    echo StockBalanceClass::getTotalItemsQuantity();
                                ?>
                            </div>
                            <div class="change">+12 this week</div>
                            </div>
                            <div class="stat-card">
                            <h3>Total Stock Value</h3>
                            <div class="value"><?php echo StockBalanceClass::getTotalItemsPrice(); ?> Birr</div>
                            <div class="change">+$2,450 this week</div>
                            </div>
                            <div class="stat-card">
                            <h3>Number of Stores</h3>
                            <div class="value">
                                <?php
                                    include '../models/StoreClass.php';
                                    echo StoreClass::getTotalStoreCount()
                                ?>
                            </div>
                            <div class="change">+1 this month</div>
                            </div>
                            <div class="stat-card">
                            <h3>Number of Storeman</h3>
                            <div class="value">
                                <?php
                                    echo UserClass::getTotalStoremanCount();
                                ?>
                            </div>
                            <div class="change">+2 this month</div>
                            </div>
                        </div>

                        <div class="chart-container">
                            <h2>Inventory Overview</h2>
                            <canvas id="inventoryChart" height="100"></canvas>
                        </div>

                        <div class="activity-log">
                            <?php
                                include '../models/SystemLogClass.php';
                                //include '../models/UserClass.php';
                                $syslogs = SystemLogClass::fetchRecentLogs();
                            ?>
                            <h2>Recent System Activity</h2>
                            <?php
                            $length = count($syslogs);
                                for ($i=0; $i<$length; $i++) {
                                    if ($syslogs == 0) {
                                        break;
                                    }
                                    $syslog = $syslogs[$i];
                                    echo "<div class='log-entry'>";
                                        echo "<div class='user'>".UserClass::fetchUserFullnameByID($syslog->getUserID())."</div>";
                                        echo "<div class='timestamp'>".$syslog->getTimedate()."</div>";
                                        echo "<div class='action'>".$syslog->getLogaction()."</div>";
                                    echo "</div>";
                                }
                            ?>
                        </div>

                    </div>
                </div>            
            </div>

            

            <?php
                require '../templates/mainfootertemplate.php';
            ?>
            
            <script src="../public/js/notificationbellpanelscript.js"></script>
            <script src="../public/js/sidebarnavscript.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <!-- <script src="../public/js/admindashboardnewScript.js"></script> -->

            <script>
                // Get canvas context
                const ctx = document.getElementById('inventoryChart').getContext('2d');

                // Create chart
                const inventoryChart = new Chart(ctx, {
                    type: 'bar', // Change to 'line', 'pie', etc.
                    data: {
                        labels: ['Item A', 'Item B', 'Item C', 'Item D', 'Item E'], // Example labels
                        datasets: [{
                            label: 'Stock Quantity',
                            data: [12, 19, 7, 15, 5], // Example data
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.6)',
                                'rgba(54, 162, 235, 0.6)',
                                'rgba(255, 206, 86, 0.6)',
                                'rgba(75, 192, 192, 0.6)',
                                'rgba(153, 102, 255, 0.6)'
                            ],
                            borderColor: 'rgba(0,0,0,0.2)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                            },
                            legend: {
                                position: 'top',
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        onClick: (e, elements) => {
                            if (elements.length > 0) {
                                const month = inventoryChart.data.labels[elements[0].index];
                                alert(`You clicked on data for ${month}`);
                            }
                        }
                    }
                });
            </script>
<!-- 
            <script>
                fetch("../controllers/chart_backend.php")  // PHP script that returns JSON
                    .then(response => response.json())
                    .then(chartData => {
                        const ctx = document.getElementById('inventoryChart').getContext('2d');
                        new Chart(ctx, {
                            type: 'bar', // Try 'pie', 'line', etc.
                            data: {
                                labels: chartData.labels,
                                datasets: [{
                                    label: 'Stock Quantity',
                                    data: chartData.data,
                                    backgroundColor: [
                                        'rgba(255, 99, 132, 0.6)',
                                        'rgba(54, 162, 235, 0.6)',
                                        'rgba(255, 206, 86, 0.6)',
                                        'rgba(75, 192, 192, 0.6)',
                                        'rgba(153, 102, 255, 0.6)'
                                    ],
                                    borderColor: 'rgba(0,0,0,0.2)',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: { beginAtZero: true }
                                }
                            }
                        });
                    });
                </script> -->
            
        </div>
    </body>
</html>