<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storeman Dashboard</title>
    <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
    <link rel="stylesheet" href="../public/css/storemandashboardpgstyle.css">
    <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
    <link rel="stylesheet" href="../public/css/notificationbellpanelstyle.css">
    <link rel="stylesheet" href="../libraries/fontawsome/css/all.min.css">
</head>
<body>

    <?php
        require '../templates/dashboardheadertemplate.php';
    ?>

    <div class="container">
        
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <span>Navigation</span>
                <button class="collapse-btn"><i class="fas fa-chevron-left" id="collapse-icon"></i></button>
            </div>
            <nav class="sidebar">
  
  <ul class="nav-links">
    <!-- Your menu items here -->
  </ul>
</nav>
            <ul class="nav-links">
    <li onclick="window.location.href='admindashboardpage.php'" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></li>
    <!--<li onclick="window.location.href='categorymanagementpage.php'"><i class="fas fa-tags"></i> <span>Categories</span></li>
    <li onclick="window.location.href='unitmanagementpage.php'"><i class="fas fa-ruler-combined"></i> <span>Units of Measurement</span></li>-->
    <li onclick="window.location.href='stockinpage.php'"><i class="fas fa-arrow-down"></i> <span>Stock In</span></li>
    <li onclick="window.location.href='stockoutpage.php'"><i class="fas fa-arrow-up"></i> <span>Stock Out</span></li>
    <li onclick="window.location.href='stocktransferpage.php'"><i class="fas fa-exchange-alt"></i> <span>Transfer Stock</span></li>
    <li onclick="window.location.href='itemmanagementpage.php'"><i class="fas fa-box"></i> <span>Items List</span></li>
    <!--<li onclick="window.location.href='managestorespage.php'"><i class="fas fa-store"></i> <span>Stores</span></li>
    <li><i class="fas fa-users"></i> <span>Users</span></li>-->
    <li><i class="fas fa-file-invoice"></i> <span>Requisitions</span></li>
    <!--<li><i class="fas fa-clipboard-list"></i> <span>System Logs</span></li>-->
    <li><i class="fas fa-clipboard-list"></i> <span>Stock Summary</span></li>
    <li onclick="window.location.href='reportspage.php'"><i class="fas fa-file-alt"></i> <span>Reports</span></li>
</ul>
        </nav>

        <div class="main-content">
        <div class="dashboard-content">

            <h1> <i class="fa-solid fa-table-columns"></i> Welcome, Storeman</h1>
            <section class="store-alerts">
                    <h3>Store Alerts</h3>
                    <ul>
                        <li>Items below reorder point in this store (X)</li>
                        <li>Stock balance critical</li>
                    </ul>
                </section>

                <section class="store-summary">
                    <h3>Store Summary Status</h3>
                    <ul>
                        <li>Total Items in This Store</li>
                        <li>Stock-In Today</li>
                        <li>Stock-Out Today</li>
                    </ul>
                </section>

                <section class="quick-actions">
                    <h3>Quick Action Buttons</h3>
                    <button onclick="recordStockIn()">Record Stock In</button>
                    <button onclick="recordStockOut()">Record Stock Out</button>
                    <button onclick="transferStock()">Transfer Stock</button>
                    <button onclick="generateRequisition()">Generate Requisition</button>
                </section>

                <section class="recent-activity">
                    <h3>Recent Activity (This Store Only)</h3>
                    <ul id="activityList">
                        <!-- Dynamic content will be added here -->
                    </ul>
                </section>
        </div>

            <!-- Footer -->
           
        </div>
    </div>
    </div>
    
    <?php
        require '../templates/mainfootertemplate.php';
    ?>

    <script src="../public/js/notificationbellpanelscript.js"></script>
    <script src="../public/js/sidebarnavscript.js"></script>
</body>
</html>