<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Requisitions</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/requisitionspgstyle.css">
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

                <main class="main-content">
                    <div class="page-header">
                        <div class="headera">
                            <h1 class="page-title">
                            <i class="fas fa-file-invoice"></i>
                            Requisitions
                            </h1>
                        </div>
                        <div class="top-controls">
                            <button id="addNewBtn" class="btn-primary" onclick="window.location.href='createnewrequisitionpage.php'">
                                <i class="fas fa-plus"></i> Add New Requisition
                            </button>
                            <div class="search-box">
                                <input type="text" placeholder="Search by requester, store, or status...">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="requisition-table-container">
                        <table class="requisition-table">
                            <thead>
                                <tr>
                                    <th>Reg. No.</th>
                                    <th>Requested By</th>
                                    <th>Store</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>RQ-001</td>
                                    <td>Hanan A.</td>
                                    <td>Train</td>
                                    <td><span class="status-badge reading">Pending</span></td>
                                    <td class="actions">
                                        <button class="btn-view" onclick="window.location.href='viewrequisitionpage.php'"><i class="fas fa-eye"></i> View</button>
                                        <button class="btn-edit" onclick="window.location.href='editrequisitionpage.php'"><i class="fas fa-edit"></i> Edit</button>
                                        <button class="btn-delete"><i class="fas fa-trash"></i> Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>RQ-002</td>
                                    <td>Abel A.</td>
                                    <td>Lab</td>
                                    <td><span class="status-badge approved">Approved</span></td>
                                    <td class="actions">
                                        <button class="btn-view" onclick="window.location.href='viewrequisitionpage.php'"><i class="fas fa-eye"></i> View</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>RQ-003</td>
                                    <td>Kewser M.</td>
                                    <td>Supply</td>
                                    <td><span class="status-badge rejected">Rejected</span></td>
                                    <td class="actions">
                                        <button class="btn-view" onclick="window.location.href='viewrequisitionpage.php'"><i class="fas fa-eye"></i> View</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>RQ-004</td>
                                    <td>John D.</td>
                                    <td>Main Store</td>
                                    <td><span class="status-badge fulfilled">Fulfilled</span></td>
                                    <td class="actions">
                                        <button class="btn-view" onclick="window.location.href='viewrequisitionpage.php'"><i class="fas fa-eye"></i> View</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="table-footer">
                        <div class="filters">
                            <select id="statusFilter">
                                <option value="">All Statuses</option>
                                <option value="reading">Reading</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                                <option value="fulfilled">Fulfilled</option>
                            </select>
                            <select id="storeFilter">
                                <option value="">All Stores</option>
                                <option value="train">Train</option>
                                <option value="lab">Lab</option>
                                <option value="supply">Supply</option>
                                <option value="main">Main Store</option>
                            </select>
                        </div>
                        
                        <div class="pagination">
                            <button class="page-btn"><i class="fas fa-chevron-left"></i></button>
                            <span class="page-info">Page 1 of 1</span>
                            <button class="page-btn"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    </div>
                </main>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

        </div>
    </body>
</html>