<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Home</title>
        <link rel="stylesheet" href="../public/css/homepgstyle.css">
        <link rel="stylesheet" href="../public/css/headerNavFooterStyle.css">
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
    </head>
    <body>

        <?php
            $activePage = 'home';
            require '../templates/frontheadertemplate.php';
        ?>

        <section class="hero">
            <div class="slideshow">
                <div class="slide active" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../public/images/warehouseimage1.jpg);">
                    <div class="slide-content">
                        <h2>Smart Stock In & Out</h2>
                        <p>Easily track inventory movement across your stores.<br><br>Storeman can quickly record goods received or issued using a user-friendly interface, while the system automatically updates real-time stock balances.</p>
                        <a href="loginpage.php" class="btn">LOGIN</a>
                    </div>
                </div>
                <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../public/images/warehouseimage2.jpg);">
                    <div class="slide-content">
                        <h2>Reorder Alert & Requisition</h2>
                        <p>Never run out of critical items. <br><br>The system monitors stock levels and automatically alerts you when an item reaches its reorder point. Store users can instantly generate requisition forms to request restocking before it's too late.</p>
                        <a href="#" class="btn">LOGIN</a>
                    </div>
                </div>
                <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../public/images/warehouseimage3.jpg);">
                    <div class="slide-content">
                        <h2>Store-to-Store Transfers</h2>
                        <p>Move items between locations without the confusion.<br><br>Easily transfer stock between different stores or warehouses while maintaining a detailed history of item movements for future reference and accountability.</p>
                        <a href="#" class="btn">LOGIN</a>
                    </div>
                </div>
                <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../public/images/warehouseimage4.jpg);">
                    <div class="slide-content">
                        <h2>Real-Time Reports</h2>
                        <p>Make informed decisions with up-to-date inventory reports.<br><br>View current stock summaries, item movement logs, reorder reports, and stock in / out history — all presented in a clean, accessible format for both storeman and administrators.</p>
                        <a href="loginpage.php" class="btn">LOGIN</a>
                    </div>
                </div>
            </div>
            <div class="slide-indicators">
                <div class="indicator active" data-slide="0"></div>
                <div class="indicator" data-slide="1"></div>
                <div class="indicator" data-slide="2"></div>
                <div class="indicator" data-slide="3"></div>
            </div>
        </section>

        <section class="features">
            <h2>Key Features</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">📁</div>
                    <h3>Item Management</h3>
                    <p>Manage your items  in the inventory<br> You can register items create item category and add new items.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏪</div>
                    <h3>Store Management</h3>
                    <p>Manage your stores by creating stores or new warehouse location and by assigning new storeman.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📥📤</div>
                    <h3>Stock In / Out</h3>
                    <p>Record goods received (stock in) and issue stock (stock out) plus track stock balance in real-time.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚨</div>
                    <h3>Reorder & Alerts</h3>
                    <p>Get an alert when items reach reorder point and perform store requisition.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔁</div>
                    <h3>Store Transfer</h3>
                    <p>Perform store transfer by transfering stock between stores and item movement will be recorded.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Get Reports</h3>
                    <p>Receive reports like current stock summary and item movement history and also reorder report and lastly stock in / out log.</p>
                </div>
            </div>
        </section>

        <?php
            require '../templates/frontfootertemplate.php';
        ?>

        <script src="../public/js/homepgscript.js"></script>
    </body>
</html>