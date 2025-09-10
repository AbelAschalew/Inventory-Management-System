<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Users Management</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
        <link rel="stylesheet" href="../public/css/systemuserspgstyle.css">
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
            .main-content {
                min-width: 70%;
            }
            .page-controls a {
                text-decoration: none;
                color: black;
                margin-right: 10px;
            }
            #activepgn {
                color: blue;
            }
            .myrow input, .myrow select {
                width: 80px;
                min-height: 30px;
                border: 2px dashed orange;
            }
            .save-btn {
                color: white;
                background: green;
                border: none;
                width: 65px;
                border-radius: 5px;
                font-size: 14px;
                padding-top: 2px;
                padding-bottom: 2px;
            }
            .page-controls {
                display: inline;
                width: 75%;
            }
            .pagination {
                display: flex;
                margin-top: 20px;
                padding-left: 10px;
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
                    $activePg = 'users';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <div class="headera">
                        <h1 class="page-title">
                            <i class="fas fa-users"></i>
                            Users Management
                        </h1>
                    </div>
                    
                    <div class="top-controls">
                        <div>
                            <input type="text" class="search-field" placeholder="Search by username or full name...">
                        </div>
                        <div>
                            <button class="add-user-btn"  onclick="window.location.href='addnewuserpage.php'">+ Add New User</button>
                        </div>
                    </div>
                    
                    <div class="table-container">
                        <?php
                            include '../models/UserClass.php';
                            $page = isset($_GET['usrpage']) ? (int)$_GET['usrpage'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $users = UserClass::fetchUsersTable($offset, $limit);
                            $totalusers = UserClass::getTotalUsers();
                            $totalpages = ceil ($totalusers / $limit);
                            $roleArray = [
                                ["id" => 1, "name" => "Admin"],
                                ["id" => 2, "name" => "Storeman"]
                            ];
                            $userstatusArray = [
                                ["id" => "Active", "name" => "Active"],
                                ["id" => "Inactive", "name" => "Inactive"]
                            ];
                        ?>
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th>Full Name</th>
                                    <th>Username</th>
                                    <th>Role</th>
                                    <th>Email</th>
                                    <th>Phone No.</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($users);
                                    for ($i=0; $i<$length; $i++) {
                                        $user = $users[$i];
                                        echo "<tr class='myrow' data-id='".$user->getUserID()."'>";
                                            echo "<td class='editable' data-field='fullname'>".$user->getFirstname()." ".$user->getMiddlename()." ".$user->getLastname()."</td>";
                                            echo "<td class='editable' data-field='username'>".$user->getUsername()."</td>";
                                            echo "<td class='editable-select' data-field='rolename' data-value='".$user->getRoleID()."'>".UserClass::fetchRolenameByID($user->getRoleID())."</td>";
                                            echo "<td class='editable' data-field='email'>".$user->getEmail()."</td>";
                                            echo "<td class='editable' data-field='phone'>".$user->getPhone()."</td>";
                                            echo "<td class='editable-select' data-field='userstatus' data-value='".$user->getUserstatus()."'>".$user->getUserstatus()."</td>";
                                            echo "<td class='actions-cell'>";
                                                echo "<button class='action-btn edit-btn'><i class='fas fa-edit'></i> Edit</button>";
                                                echo "<button class='save-btn' style='display:none;'><i class='fas fa-save'></i>Save</button>";
                                            echo "</td>";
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
                                    echo "<a href='?usrpage=".($page-1)."' class='page-btn'>Previous</a>";
                                }
                                for ($j=1; $j<=$totalpages; $j++) {
                                    if ($j == $page) {
                                        echo "<a id='activepgn' href='?usrpage=$j' class='page-btn activepag'>".$j."</a>";
                                    } else {
                                        echo "<a href='?usrpage=$j' class='page-btn'>".$j."</a>";
                                    }
                                }
                                if ($page < $totalpages) {
                                    echo "<a href='?usrpage=".($page+1)."' class='page-btn'>Next</a>";
                                }
                                echo "<a href='?usrpage=$totalpages' class='page-btn'>Last</a>";
                            ?>
                        </div>
                        <?php
                            $start = $offset + 1;
                            $end = min ($offset+$limit, $totalusers);
                            echo "<div class='count-display'>Showing".$start."-".$end." out of ".$totalusers." users</div>";
                        ?>
                    </div>
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

            <!-- below is making the edit button functional-->
             <script>
                const roles = <?= json_encode($roleArray) ?>;
                const status = <?= json_encode($userstatusArray) ?>;

                document.querySelectorAll(".action-btn.edit-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const row = btn.closest("tr");
                        
                        // Editable text inputs
                        row.querySelectorAll(".editable").forEach(cell => {
                            let value = cell.textContent.trim();
                            if (value === "Undefined") value = ""; // handle avgprice "Undefined"
                            cell.innerHTML = `<input type="text" value="${value}">`;
                        });
                        
                        // Editable select fields
                        row.querySelectorAll(".editable-select").forEach(cell => {
                            const field = cell.dataset.field;
                            const value = cell.dataset.value;
                            const source = field === "rolename" ? roles : status;
                            
                            let options = source.map(opt => 
                                `<option value="${opt.id}" ${opt.id == value ? "selected" : ""}>${opt.name}</option>`
                            ).join("");
                            
                            cell.innerHTML = `<select>${options}</select>`;
                        });
                        
                        row.querySelector(".action-btn.edit-btn").style.display = "none";
                        row.querySelector(".save-btn").style.display = "inline-block";
                    });
                });

                document.querySelectorAll(".save-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const row = btn.closest("tr");
                        const id = row.dataset.id;
                        
                        const data = {};
                        row.querySelectorAll(".editable").forEach(cell => {
                            data[cell.dataset.field] = cell.querySelector("input").value.trim();
                        });
                        row.querySelectorAll(".editable-select").forEach(cell => {
                            data[cell.dataset.field] = cell.querySelector("select").value;
                        });
                        
                        // Send AJAX update
                        fetch("../controllers/update_user.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/json" },
                            body: JSON.stringify({ id, ...data })
                            
                        })
                            .then(res => res.json())
                            .then(res => {
                                if (res.success) {
                                    
                                    // Update row without reload
                                    row.querySelectorAll(".editable").forEach(cell => {
                                        const field = cell.dataset.field;
                                        cell.textContent = data[field] || "Undefined";
                                    });
                                    row.querySelectorAll(".editable-select").forEach(cell => {
                                        const field = cell.dataset.field;
                                        const source = field === "rolename" ? roles : status;
                                        const selected = source.find(opt => opt.id == data[field]);
                                        cell.textContent = selected ? selected.name : "";
                                        cell.dataset.value = data[field]; // update dataset
                                    });

                                    row.querySelector(".edit-btn").style.display = "inline-block";
                                    row.querySelector(".save-btn").style.display = "none";
                                    alert("User Updated Successfully!");
                                } else {
                                    alert("Update failed!");
                                }
                            });
                    });
                });

            </script>
            <!-- <script>
                document.querySelectorAll(".action-btn.edit-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const row = btn.closest("tr");
                        row.querySelectorAll(".editable").forEach(cell => {
                            let value = cell.textContent.trim();
                            if (value === "Undefined") value = "";
                            cell.innerHTML = `<input type="text" value="${value}">`;
                        });
                        row.querySelectorAll(".editable-select").forEach(cell => {
                            const field = cell.dataset.field;
                            const value = cell.dataset.value;
                            if (field === "rolename") {
                                cell.innerHTML = `<select><option value="1">Admin</option><option value="2">Storeman</option></select>`;
                            } else {
                                cell.innerHTML = `<select><option value="Active">Active</option><option value="Inactive">Inactive</option></select>`;
                            }
                        });
                        row.querySelector(".action-btn.edit-btn").style.display = "none";
                        row.querySelector(".save-btn").style.display = "inline-block";
                    }); 
                });
                document.querySelectorAll(".save-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const row = btn.closest("tr");
                        const id = row.dataset.id;
                        const data = {};
                        row.querySelectorAll(".editable").forEach(cell => {
                            data[cell.dataset.field] = cell.querySelector("input").value.trim();
                        });
                        row.querySelectorAll(".editable-select").forEach(cell => {
                            data[cell.dataset.field] = cell.querySelector("select").value;
                        });
                        fetch("../controllers/update_user.php", {
                            method: "POST",
                            headers: {"Content-Type": "application/json"},
                            body: JSON.stringify({ id, ...data })
                        }) .then (res => res.json())
                            .then(res => {
                                if (res.success) {
                                    row.querySelectorAll(".editable").forEach(cell => {
                                        const field = cell.dataset.field;
                                        cell.textContent = data[field] || "Undefined";
                                    });
                                    row.querySelectorAll(".editable-select").forEach(cell => {
                                        const field = cell.dataset.field;
                                        let source;
                                        if (field === "rolename") {
                                            source = ["Admin", "Storeman"];
                                        } else {
                                            source = ["Active", "Inactive"];
                                        }
                                        const selected = source.find(opt => opt.id == data[field]);
                                        cell.textContent = selected ? selected.name : "";
                                        cell.dataset.value = data[field]; // update dataset
                                    });
                                    row.querySelector(".edit-btn").style.display = "inline-block";
                                    row.querySelector(".save-btn").style.display = "none";
                                    alert("User Updated Successfully!");
                                } else {
                                    alert("Update failed!");
                                }
                            }).catch(err => {
                                console.error(err);
                                alert("An error occured!");
                            });
                    });
                });
            </script> -->

        </div>
    </body>
</html>