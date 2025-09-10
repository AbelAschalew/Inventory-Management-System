<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>View Requisition Page</title>
        <link rel="icon" type="icon-x/image" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/viewrequisitionpgstyle.css">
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
                <h1>View Requisition</h1>
                <a href="requisitionspage.php" class="back-btn">[Back to Requisitions]</a>

                <div class="requisition-details">
                    <h2>View Requisition Details</h2>
                    <div class="info-section">
                        <h3>Requisition Info</h3>
                        <p><strong>Requisition ID:</strong> RQ-001</p>
                        <p><strong>Requested By:</strong> Abel Aschalew</p>
                        <p><strong>Store:</strong> Main Store</p>
                        <p><strong>Request Date:</strong> 2025-07-05</p>
                        <p><strong>Status:</strong> <span id="status">Pending maintenance tools</span></p>
                        <p><strong>Purpose:</strong> Requesting maintenance tools</p>
                    </div>
                    <div class="info-section" id="approval-info" style="display: none;">
                        <h3>Approval Info</h3>
                        <p><strong>Approved By:</strong> <span id="approved-by"></span> (if approved)</p>
                        <p><strong>Approved Date:</strong> <span id="approved-date"></span> (if approved)</p>
                        <p><strong>Remarks:</strong> <span id="remarks"></span></p>
                    </div>
                    <div class="info-section">
                        <h3>Requested Items</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Quantity Requested</th>
                                    <th>Unit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Wrench</td>
                                    <td>5</td>
                                    <td>Pcs</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="actions" id="action-buttons">
                    <button id="edit-btn">[Edit]</button>
                    <button id="approve-btn" style="display: none;">[Approve]</button>
                    <button id="reject-btn" style="display: none;">[Reject]</button>
                    <button id="print-btn">[Print]</button>
                </div>
            </div>
        
        </div>
    </body>
</html>