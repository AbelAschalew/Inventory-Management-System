<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Create New Requisition</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/createnewrequisitionpgstyle.css">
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
                    $activePg = 'requisitions';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-file-invoice"></i>
                            Create New Requisition
                        </h1>
                    </div>
            
                    <div class="requisition-form">
                        <form action="../controllers/createnewrequisitionformValidater.php" name="createrequisitionform" method="POST">
                            <h3>Create Requisition</h3>
                            <div class="form-group">
                                <label for="requisition-title">Requisition Title:</label>
                                <input type="text" id="requisition-title" required>
                            </div>
                            <div class="form-group">
                                <label for="requested-by">Requested By:</label>
                                <input type="text" id="requested-by" value="">
                            </div>
                            <div class="form-group">
                                <label for="request-date">Requested Date:</label>
                                <input type="date" id="request-date" value="2025-07-21">
                            </div>
                            <div class="form-group">
                                <label for="store">Store:</label>
                                <select id="store">
                                    <option value="Main Store">Main Store</option>
                                    <option value="Branch Store">Branch Store</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="priority-level">Priority Level:</label>
                                <select id="priority-level">
                                    <option value="High">High</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Low">Low</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="notes">Notes:</label>
                                <textarea id="notes" rows="3"></textarea>
                            </div>
                        
                    </div>

                    <div class="items-table">
                        <h3>Requested Items</h3>
                        <table id="items-table">
                            <thead>
                                <tr>
                                    <th>Item Category</th>
                                    <th>Item Name</th>
                                    <th>Qty</th>
                                    <th>Unit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="items-body">
                                <tr>
                                    <td>
                                        <select class="item-category">
                                            <option value="Electronics">Electronics</option>
                                            <option value="Furniture">Furniture</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="item-name" placeholder="Item Name" required></td>
                                    <td><input type="number" class="item-quantity" min="1" required></td>
                                    <td><input type="text" class="item-unit" value="Pcs" readonly></td>
                                    <td><button class="remove-btn">[X Remove]</button></td>
                                </tr>
                                <tr>
                                    <td>
                                        <select class="item-category">
                                            <option value="Electronics">Electronics</option>
                                            <option value="Furniture">Furniture</option>
                                        </select>
                                    </td>
                                    <td><input type="text" class="item-name" placeholder="Item Name" required></td>
                                    <td><input type="number" class="item-quantity" min="1" required></td>
                                    <td><input type="text" class="item-unit" value="Pcs" readonly></td>
                                    <td><button class="remove-btn">[X Remove]</button></td>
                                </tr>
                            </tbody>
                        </table>
                        <button id="add-item-btn">[+ Add Item]</button>
                    </div>

                    <div class="actions">
                        <button type="submit" id="submit-btn">[Submit Button]</button>
                        <button type="button" id="cancel-btn" onclick="window.location.href='Requisitionspage.php'">[Cancel Button]</button>
                    </div>
                    </form>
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