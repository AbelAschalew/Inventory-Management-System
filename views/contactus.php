<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Contact US</title>
        <link rel="stylesheet" href="../public/css/contactusstyle.css">
        <link rel="stylesheet" href="../public/css/headerNavFooterStyle.css">
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
    </head> 
    <body>

        <?php
            $activePage = 'contactus';
            require '../templates/frontheadertemplate.php';
        ?>

        <section class="content">
            <div class="backImage" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(../public/images/contactUsImage.jpg);">
                <h1>Contact Us</h1>
            </div>
            <div class="contact-form">
                <form action="contact.php" method="post">
                    <label for="name">Name:</label>
                    <input type="text" id="name" name="name" required>
                    
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                    
                    <label for="subject">Subject:</label>
                    <input type="text" id="subject" name="subject" required>
                    
                    <label for="message">Message:</label>
                    <textarea id="message" name="message" rows="5" required></textarea>
                    
                    <button type="submit">Send Message</button>
                </form>
                <div class="contact-info">
                <h3>Our Office</h3>
                <p><strong>Address:</strong> Addis Abeba,Ethiopia</p>
                <p><strong>Phone:</strong>+251 900000000</p>
                <p><strong>Email:</strong> support@inventorysystem.com</p>
                <p><strong>Hours:</strong> Monday - Friday, 9:00 AM - 5:00 PM</p>
            </div>
            </div>
            
        </section>

        <?php
            require '../templates/frontfootertemplate.php';
        ?>

    </body>
</html>