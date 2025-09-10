<!DOCTYPE html>
    <head>
    <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
    <link rel="stylesheet" href="../public/css/notificationbellpanelstyle.css">
    </head>
    <body>
        <header class="header">
        
        <div class="header-left">
           
           <div class="logo">Inventory<span>System</span></div>
        </div>
        <div class="header-right">
            <div class="notification-bell" onclick="toggleNotifications()">
            🔔 <span>Notifications</span>
            <div id="notificationPanel" class="notification-panel">
                <p>Low Stock: Cement OPC (Qty: 10)</p>
                <p>Out of Stock: Steel Rod 12mm</p>
                <p>Low Stock: Sand (Qty: 5)</p>
                <p><a href="alertsnotificationspage.php">[View All Alerts]</a></p>
            </div>
        </div>
            <button onclick="window.location.href='profilepage.php'" class="btn profile">Profile</button>
            <button class="btn logout-btn" onclick="document.location.href='../controllers/logoutController.php'">Logout</button>
        </div>
    </header>
    </body>
</html>