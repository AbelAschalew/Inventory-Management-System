<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Edit Requisition Page</title>
        <link rel="icon" type="icon-x/image" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/editrequisitionpgstyle.css">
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
                <h1>Edit Requisition Page</h1>
                <a href="requisitionspage.php" class="back-btn">[Back to Requisitions]</a>

                <div class="requisition-details">
                    <h2>Edit Requisition</h2>
                    <div class="info-section">
                        <h3>Requisition Info (Editable)</h3>
                        <form action="../controllers/editrequisitionformValidater.php" name="editrequisitionform" method="POST">
                        <p><strong>Requisition ID:</strong> <span>RQ-001</span> (Read-only)</p>
                        <p><strong>Requested By:</strong> <span>Abel Aschalew</span> (Read-only)</p>
                        <p><strong>Store:</strong> 
                            <select id="store">
                                <option value="Main Store">Main Store</option>
                                <option value="Branch Store">Branch Store</option>
                            </select>
                        </p>
                        <p><strong>Request Date:</strong> <input type="date" id="request-date" value="2025-07-05"></p>
                        <p><strong>Purpose:</strong> <input type="text" id="purpose" value="Requesting maintenance tools"></p>
                    </div>
                    <div class="info-section">
                        <h3>Requested Items (Editable)</h3>
                        <table id="items-table">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Quantity</th>
                                    <th>Unit</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="items-body">
                                <tr>
                                    <td><input type="text" class="item-name" value="Hammer" readonly></td>
                                    <td><input type="number" class="item-quantity" value="5" min="1"></td>
                                    <td><input type="text" class="item-unit" value="Pcs" readonly></td>
                                    <td><button class="remove-btn">[X]</button></td>
                                </tr>
                                <tr>
                                    <td><input type="text" class="item-name" value="Wrench" readonly></td>
                                    <td><input type="number" class="item-quantity" value="3" min="1"></td>
                                    <td><input type="text" class="item-unit" value="Pcs" readonly></td>
                                    <td><button class="remove-btn">[X]</button></td>
                                </tr>
                            </tbody>
                        </table>
                        <button id="add-item-btn">[+ Add Item]</button>
                    </div>
                </div>

                <div class="actions" id="action-buttons">
                    <button type="submit" id="save-btn">[Save Changes]</button>
                    <button type="button" onclick="window.location.href='requisitionspage.php'" id="cancel-btn">[Cancel]</button>
                </div>
                </form>
            </div>

        </div>
    </body>
</html>