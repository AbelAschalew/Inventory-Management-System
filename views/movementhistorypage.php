<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Item Movement History</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/movementhistorypgstyle.css">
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

            <main class="container">
        
            <div class="panel-container">
                    <h1>ITEM MOVEMENT HISTORY</h1>
                    <a href="reportspage.php" class="back-btn">[Back to report]</a>
                    
                        <div class="form-group">
                            <strong>Store:</strong>
                            <select class="form-select">
                                <option>All Store</option>
                                <option>Main Store</option>
                                <option>Store A</option>
                                <option>Store B</option>
                                <option>Store C</option>
                                <option>Site A</option>
                                <option>Site B</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <strong>Item:</strong>
                            <select class="form-select">
                                <option>Select Item</option>
                                <option>Cement 50kg</option>
                                <option>Paint-Red</option>
                                <option>Steel Rod</option>
                                <option>Wood Plank</option>
                            </select>
                        </div>
                        <div class="search-container">
                                <input type="text" class="search-input" placeholder="Search fields..." aria-label="Search movements">
                                <button class="search-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="#666">
                                        <path d="M15.5 14h-.79l-.28-.27a6.5 6.5 0 0 0 1.48-5.34c-.47-2.78-2.79-5-5.59-5.34a6.505 6.505 0 0 0-7.27 7.27c.34 2.8 2.56 5.12 5.34 5.59a6.5 6.5 0 0 0 5.34-1.48l.27.28v.79l4.25 4.25c.41.41 1.08.41 1.49 0 .41-.41.41-1.08 0-1.49L15.5 14zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                                    </svg>
                                </button>
                        </div>
                        <br>
                        <br>
                        <div class="form-group">
                            <strong>Date From:</strong>
                            <input type="date">
                        </div>
                        <div class="form-group">
                            <strong>Date To:</strong>
                            <input type="date">
                        </div>

                        <select class="export-select">
                            <option value="">Export</option>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                        </select>
            
                    
                    <br><br><br>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Item Name</th>
                            <th>Movement Type</th>
                            <th>QTY</th>
                            <th>From Store</th>
                            <th>To Store</th>
                            <th>Reference ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>2025-07-02</td>
                            <td>Cement 50kg</td>
                            <td>Inward</td>
                            <td>100</td>
                            <td>Supplier</td>
                            <td>Main Store</td>
                            <td>PO-0001</td>
                        </tr>
                        <tr class="alt-row">
                            <td>2025-07-03</td>
                            <td>Cement 50kg</td>
                            <td>Outward</td>
                            <td>50</td>
                            <td>Main Store</td>
                            <td>Site A</td>
                            <td>REQ-0032</td>
                        </tr>
                        <tr>
                            <td>2025-07-04</td>
                            <td>Paint-Red</td>
                            <td>Transfer</td>
                            <td>20</td>
                            <td>Store B</td>
                            <td>Store C</td>
                            <td>TRF-0015</td>
                        </tr>
                        <tr class="alt-row">
                            <td>2025-07-05</td>
                            <td>Steel Rod</td>
                            <td>Outward</td>
                            <td>30</td>
                            <td>Main Store</td>
                            <td>Site B</td>
                            <td>REQ-0041</td>
                        </tr>
                    </tbody>
                </table>

                <br>
                <div class="pagination-bar">
                        <div class="total-entries">➤ Total Entries: 150</div>
                        <div class="mycont">
                        <button class="previous-btn"> <i class="fas fa-chevron-left"></i></button>
                        <button class="next-btn"> <i class="fas fa-chevron-right"></i></button>
                        </div>
                </div>    
                
            </div>

        </div>
    </body>
</html>
