<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>System Logs</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/systemlogspgstyle.css">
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
            .page-controls a {
                text-decoration: none;
                color: black;
                margin-right: 5px;
            }
            #activepgn {
                color: blue;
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
                    $activePg = 'systemlogs';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-clipboard-list"></i>
                            System Logs
                        </h1>
                    </div>        
                    <div class="filter-controls">
                        <div class="date-filter">
                            <span>Start Date:</span>
                            <input type="date">
                        </div>
                        
                        <div class="date-filter">
                            <span>End Date:</span>
                            <input type="date">
                        </div>
                        
                        <div class="user-search">
                            <input type="text" placeholder="Search User...">
                        </div>
                    
                        <div class="action-buttons">
                            <button class="search-btn">Search</button>
                            <button class="reset-btn">Reset</button>
                        </div>
                    </div>
                
                    <div class="table-container">
                        <?php
                            include '../models/SystemLogClass.php';
                            include '../models/UserClass.php';
                            $page = isset($_GET['logpage']) ? (int)$_GET['logpage'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $logs = SystemLogClass::fetchLogsTable($offset, $limit);
                            $totallogs = SystemLogClass::getTotalLogs();
                            $totalpages = ceil($totallogs / $limit);
                        ?>
                        <table class="logs-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>TimeStamp</th>
                                    <th>User</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($logs);
                                    for ($i=0; $i<$length; $i++) {
                                        $log = $logs[$i];
                                        echo "<tr>";
                                            echo "<td>".($i+1)."</td>";
                                            echo "<td>".$log->getTimedate()."</td>";
                                            echo "<td>".UserClass::fetchUserFullnameByID($log->getUserID())."</td>";
                                            echo "<td>".$log->getLogaction()."</td>";
                                        echo "</tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                
                    <div class="pagination">
                        <div class="page-controls">
                            <?php
                                if ($page > 1) {
                                    echo "<a href='?logpage=".($page-1)."' class='page-btn'>Previous</a>";
                                }
                                for ($j=1; $j<=$totalpages; $j++) {
                                    if ($j == $page) {
                                        echo "<a id='activepgn' href='?logpage=$j' class='page-btn activepag'>".$j."</a>";
                                    } else {
                                        echo "<a href='?logpage=$j' class='page-btn'>".$j."</a>";
                                    }
                                }
                                if ($page < $totalpages) {
                                    echo "<a href='?logpage=".($page+1)."' class='page-btn'>Next</a>";
                                }
                                echo "<a href='?logpage=$totalpages' class='page-btn'>Last</a>";
                            ?>
                        </div>
                        <?php
                            $start = $offset + 1;
                            $end = min ($offset+$limit, $totallogs);
                            echo "<div class='count-display'>Showing".$start."-".$end." out of ".$totallogs." logs</div>";
                        ?>
                    </div>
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