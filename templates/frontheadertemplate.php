<!DOCTYPE html>
    <head>
        <link rel="stylesheet" href="../public/css/headerNavFooterStyle.css">
    </head>
    <body>
        <header>
            <div class="logo">Inventory<span>System</span></div>
            <nav>
                <ul>
                    <li><a href="index.php" id="<?= ($activePage == 'home') ? 'active' : '' ?>">Home</a></li>
                    <li><a href="aboutUs.php" id="<?= ($activePage == 'aboutus') ? 'active' : '' ?>">About Us</a></li>
                    <li><a href="contactus.php" id="<?= ($activePage == 'contactus') ? 'active' : '' ?>">Contact Us</a></li>
                </ul>
                
            </nav>
            <button class="button" onclick="window.location.href='loginpage.php'">Log In</button>
        </header>
    </body>
</html>