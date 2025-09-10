<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../libraries/fontawsome/css/all.min.css">
    </head>
    <body>
        <nav class="sidebar">
                <div class="sidebar-header">
                    <span><i class="fas fa-bars"></i></span>
                    <button class="collapse-btn"><i class="fas fa-chevron-left" id="collapse-icon"></i></button>
                </div>
                <ul class="nav-links">
                    <li onclick="window.location.href='admindashboardpage.php'" class="<?= ($activePg == 'dashboard') ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></li>
                    <li onclick="window.location.href='itemmanagementpage.php'" class="<?= ($activePg == 'items') ? 'active' : '' ?>"><i class="fas fa-box"></i> <span>Items</span></li>
                    <li onclick="window.location.href='categorymanagementpage.php'" class="<?= ($activePg == 'categories') ? 'active' : '' ?>"><i class="fas fa-tags"></i> <span>Categories</span></li>
                    <li onclick="window.location.href='unitmanagementpage.php'" class="<?= ($activePg == 'unitsofmeasurement') ? 'active' : '' ?>"><i class="fas fa-ruler-combined"></i> <span>Units of Measurement</span></li>
                    <li onclick="window.location.href='stockinpage.php'" class="<?= ($activePg == 'stockin') ? 'active' : '' ?>"><i class="fas fa-arrow-down"></i> <span>Stock In</span></li>
                    <li onclick="window.location.href='stockoutpage.php'" class="<?= ($activePg == 'stockout') ? 'active' : '' ?>"><i class="fas fa-arrow-up"></i> <span>Stock Out</span></li>
                    <li onclick="window.location.href='stocktransferpage.php'" class="<?= ($activePg == 'stocktransfer') ? 'active' : '' ?>"><i class="fas fa-exchange-alt"></i> <span>Stock Transfer</span></li>
                    <li onclick="window.location.href='managestorespage.php'" class="<?= ($activePg == 'stores') ? 'active' : '' ?>"><i class="fas fa-store"></i> <span>Stores</span></li>
                    <li onclick="window.location.href='systemuserspage.php'" class="<?= ($activePg == 'users') ? 'active' : '' ?>"><i class="fas fa-users"></i> <span>Users</span></li>
                    <li onclick="window.location.href='Requisitionspage.php'" class="<?= ($activePg == 'requisitions') ? 'active' : '' ?>"><i class="fas fa-file-invoice"></i> <span>Requisitions</span></li>
                    <li onclick="window.location.href='reportspage.php'" class="<?= ($activePg == 'reports') ? 'active' : '' ?>"><i class="fas fa-file-alt"></i> <span>Reports</span></li>
                    <li onclick="window.location.href='systemlogspage.php'" class="<?= ($activePg == 'systemlogs') ? 'active' : '' ?>"><i class="fas fa-clipboard-list"></i> <span>System Logs</span></li>
                </ul>
            </nav>
            <!-- <script>
                let pageHeight = document.documentElement.scrollHeight;
                var sidebar = document.getElementByClassName('sidebar');
                sidebar.style.minHeight = pageHeight;
            </script> -->
    </body>
</html>