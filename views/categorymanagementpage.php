<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Category Management</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/categorymanagementpgstyle.css">
        <link rel="stylesheet" href="../public/css/commonheaderfooternavstyle.css">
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
                    $activePg = 'categories';
                    require '../templates/sidebarnavtemplate.php';
                ?>

                <div class="main-content">
                    <div class="header">
                        <h1 class="page-title">
                            <i class="fas fa-tags"></i>
                            Categories Management
                        </h1>
                    </div>
                    <div class="top-controls">
                        <button class="add-btn" onclick="window.location.href='createitemcategorypage.php'">
                            <i class="fas fa-plus"></i>
                            Add New Category
                        </button>
                        <br>
                        <div class="search-filter">
                            <input type="text" class="search-field" placeholder="Search by Category Name">
                        </div>
                    </div>
                    <!-- Items Table -->
                    <div class="table-container">
                        <?php
                            include '../models/CategoryClass.php';
                            $page = isset($_GET['catpage']) ? (int)$_GET['catpage'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $categories = CategoryClass::fetchCategoriesTable($offset, $limit);
                            $totalcategories = CategoryClass::getTotalCategories();
                            $totalpages = ceil($totalcategories / $limit);
                        ?>
                        <table class="categories-table">
                            <thead>
                                <tr>
                                    <th>Category Name</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($categories);
                                    for ($i=0; $i<$length; $i++) {
                                        $category = $categories[$i];
                                        echo "<tr class='myrow' data-id='".$category->getCategoryID()."'>";
                                            echo "<td class='editable' data-field='categoryname'>".$category->getCategoryname()."</td>";
                                            echo "<td class='editable' data-field='categorydescription'>".$category->getCategorydescription()."</td>";
                                            echo "<td class='actions-cell'>";
                                                echo "<button class='action-btn edit-btn'><i class='fas fa-edit'></i> Edit</button>";
                                                echo "<button class='save-btn' style='display:none;'><i class='fas fa-save'></i>Save</button>";
                                                echo "<button style='background:red;' class='action-btn delete-btn'><i class='fas fa-trash'></i> Disable</button>";
                                            echo "</td>";
                                        echo "</tr>";
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="pagination">
                        <div class="page-controls">
                            <?php
                                if ($page > 1) {
                                    echo "<a href='?catpage=".($page-1)."' class='page-btn'>Previous</a>";
                                }
                                for ($j=1; $j<=$totalpages; $j++) {
                                    if ($j == $page) {
                                        echo "<a id='activepgn' href='?catpage=$j' class='page-btn activepag'>".$j."</a>";
                                    } else {
                                        echo "<a href='?catpage=$j' class='page-btn'>".$j."</a>";
                                    }
                                }
                                if ($page < $totalpages) {
                                    echo "<a href='?catpage=".($page+1)."' class='page-btn'>Next</a>";
                                }
                                echo "<a href='?catpage=$totalpages' class='page-btn'>Last</a>";
                            ?>
                        </div>
                        <?php
                            $start = $offset + 1;
                            $end = min ($offset+$limit, $totalcategories);
                            echo "<div class='count-display'>Showing".$start."-".$end." out of ".$totalcategories." categories</div>";
                        ?>
                        <!-- <div class="count-display">Showing 1-5 out of 25 items</div> -->
                    </div>            
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src="../public/js/sidebarnavscript.js"></script>

            <!-- making the edit functionality work -->
            <script>
                document.querySelectorAll(".action-btn.edit-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const row = btn.closest("tr");
                        row.querySelectorAll(".editable").forEach(cell => {
                            let value = cell.textContent.trim();
                            if (value === "Undefined") value = "";
                            cell.innerHTML = `<input type="text" value="${value}">`;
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
                        fetch("../controllers/update_category.php", {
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
                                    row.querySelector(".edit-btn").style.display = "inline-block";
                                    row.querySelector(".save-btn").style.display = "none";
                                    alert("Category Updated Successfully!");
                                } else {
                                    alert("Update failed!");
                                }
                            }).catch(err => {
                                console.error(err);
                                alert("An error occured!");
                            });
                    });
                });
            </script>

            <!-- making the disable functionality work -->
             <script>
                document.querySelectorAll(".delete-btn").forEach(btn => {
                    btn.addEventListener("click", function () {
                        const row = btn.closest("tr");
                        const id = row.dataset.id;

                        if (!confirm("Are you sure you want to disable this category?")) return;

                        fetch("../controllers/disable_category.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/json" },
                            body: JSON.stringify({ id })
                        })
                        .then(res => res.json())
                        .then(res => {
                            if (res.success) {
                                // Option 1: visually remove the row
                                row.remove();

                                // Option 2: mark as disabled (if you prefer keeping it visible)
                                // row.classList.add("disabled-row");
                                // row.querySelector(".delete-btn").disabled = true;

                                alert("Category disabled successfully!");
                            } else {
                                alert("Failed to disable category!");
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            alert("An error occurred!");
                        });
                    });
                });
            </script>

        </div>
    </body>
</html>