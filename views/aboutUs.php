<!DOCTYPE html>
<html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>About US</title>
            <link rel="stylesheet" href="../public/css/aboutusStyle.css">
            <link rel="stylesheet" href="../public/css/headerNavFooterStyle.css">
            <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        </head>
    <body>

        <?php
            $activePage = 'aboutus';
            require '../templates/frontheadertemplate.php';
        ?>

        <div class="backImage" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../public/images/contactUsImage.jpg);">
            <h1>About Us</h1>
        </div>

        <section class="content">
            <div class="item-container">
                <div class="item-card">
                    <h2>👥 Development Team</h2>
                    <p>This project was developed by <b>Abel</b>, <b>Hanan</b>, and <b>Kewser</b> during an internship at Exceed IT Systems as part of a learning initiative in web-based system development.</p>
                </div>
                <div class="item-card">
                    <h2>🧾 System Overview</h2>
                    <p>This Inventory Management system is a web-based application designed to help organizations efficiently manage and track inventory across multiple store locations. It streamlines stock in/out operations, monitor stock levels in real-time, generates reports, and supports internal requisitions and transfers.</p>
                </div>
                <div class="item-card">
                    <h2>👨‍💻 Project Purpose</h2>
                    <p>The system was developed to replace error-prone manual stock handling and to ensure that organizations can maintain accurate, up-to-date inventory records while improving stock visibility and reducing shortages.</p>
                </div>
                <div class="item-card">
                    <h2>💡 Technologies Used</h2>
                    <ul>
                        <li>HTML</li>
                        <li>CSS</li>
                        <li>JavaScript</li>
                        <li>PHP</li>
                        <li>MySQL</li>
                        <li>XAMPP</li>
                    </ul>
                </div>
            </div>
        </section>

        <?php
            require '../templates/frontfootertemplate.php';
        ?>

    </body>
</html>