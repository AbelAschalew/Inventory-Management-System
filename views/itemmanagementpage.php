<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Item Management</title>
        <link rel="icon" type="image/icon-x" href="../public/images/favicon.png">
        <link rel="stylesheet" href="../public/css/itemmanagementpgstyle.css">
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
                    $activePg = 'items';
                    require '../templates/sidebarnavtemplate.php';
                ?>
            
                <div class="main-content" style="width: 80%;">
                    <div class="header">
                        <h1 class="page-title">
                            <i class="fas fa-box"></i>
                            Items Management
                        </h1>
                    </div>
                    <div class="top-controls">
                        <button class="add-btn" onclick="window.location.href='itemregistrationpage.php'">
                            <i class="fas fa-plus"></i>
                            Add New Item
                        </button>
                        <br>
                        <div class="search-filter">
                            <input type="search" class="search-field" placeholder="Search by Item Name">
                            <!-- <select class="filter-select">
                                <option value="">All Categories</option>
                                <option value="Stationery">Stationery</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Furniture">Furniture</option>
                                <option value="Office Supplies">Office Supplies</option>
                                <option value="IT Equipment">IT Equipment</option>
                            </select> -->
                            <input type="search" class="search-field" placeholder="Search by Category">

                        </div>
                    </div>
                    
                    <!-- Items Table -->
                    <div class="table-container">
                        <?php
                            include '../models/UnitofmeasurementClass.php';
                            include '../models/CategoryClass.php';
                            include '../models/ItemClass.php';
                            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                            $limit = 5;
                            $offset = ($page-1) * $limit;
                            $items = ItemClass::fetchItemsTable($offset, $limit);
                            $totalitems = ItemClass::getTotalItems();
                            $totalpages = ceil ($totalitems / $limit);
                            $categories = CategoryClass::fetchCategoryList();
                            $units = UnitofmeasurementClass::fetchUnitList();
                            $categoryArray = [];
                            if ($categories == null) {
                                $categoryArray == null;
                            } else {
                                while ($row = $categories->fetch_assoc()) {
                                    $categoryArray[] = [
                                        'id' => $row['categoryid'],
                                        'name' => $row['categoryname']
                                    ];
                                }
                            }
                            $unitArray = [];
                            if ($units == null) {
                                $unitArray == null;
                            } else {
                                while ($row = $units->fetch_assoc()) {
                                    $unitArray[] = [
                                        'id' => $row['unitid'],
                                        'name' => $row['unitname']
                                    ];
                                }
                            }
                        ?>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Unit</th>
                                    <th>Reorder Level</th>
                                    <th>Average Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $length = count($items);
                                    for ($i=0; $i<$length; $i++) {
                                        $item = $items[$i];
                                        echo "<tr class='myrow' data-id='".$item->getItemID()."'>";
                                            echo "<td class='editable' data-field='itemname'>".$item->getItemname()."</td>";
                                            echo "<td class='editable' data-field='itemdescription'>".$item->getItemdescription()."</td>";
                                            echo "<td class='editable-select' data-field='categoryid' data-value='".$item->getCategoryID()."'>".CategoryClass::fetchCategorynameByID($item->getCategoryID())."</td>";
                                            echo "<td class='editable-select' data-field='unitid' data-value='".$item->getUnitofmeasurementID()."'>".UnitofmeasurementClass::fetchUnitnameByID($item->getUnitofmeasurementID())."</td>";
                                            echo "<td class='editable' data-field='reorderlevel'>".$item->getReorderlevel()."</td>";
                                            if ($item->getItemaverageprice()==0){
                                                echo "<td class='editable' data-field='avgprice'>Undefined</td>";
                                            } else {
                                                echo "<td class='editable' data-field='avgprice'>".$item->getItemaverageprice()."</td>";
                                            }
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
                                    echo "<a href='?page=".($page-1)."' class='page-btn'>Previous</a>";
                                }
                                for ($j=1; $j<=$totalpages; $j++) {
                                    if ($j == $page) {
                                        echo "<a id='activepgn' href='?page=$j' class='page-btn activepag'>".$j."</a>";
                                    } else {
                                        echo "<a href='?page=$j' class='page-btn'>".$j."</a>";
                                    }
                                }
                                if ($page < $totalpages) {
                                    echo "<a href='?page=".($page+1)."' class='page-btn'>Next</a>";
                                }
                                echo "<a href='?page=$totalpages' class='page-btn'>Last</a>";
                            ?>
                        </div>
                        <?php
                            $start = $offset + 1;
                            $end = min ($offset+$limit, $totalitems);
                            echo "<div class='count-display'>Showing".$start."-".$end." out of ".$totalitems." items</div>";
                        ?>
                        <!-- <div class="count-display">Showing 1-5 out of 25 items</div> -->
                    </div>           
                </div>
            </div>

            <?php
                require '../templates/mainfootertemplate.php';
            ?>

            <script src=""></script>
            <script src="../public/js/sidebarnavscript.js"></script>

        </div>

        <!-- below is making the edit button functional-->
        <script>
            const categories = <?= json_encode($categoryArray) ?>;
            const units = <?= json_encode($unitArray) ?>;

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
                        const source = field === "categoryid" ? categories : units;
                        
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
                    fetch("../controllers/update_item.php", {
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
                                    const source = field === "categoryid" ? categories : units;
                                    const selected = source.find(opt => opt.id == data[field]);
                                    cell.textContent = selected ? selected.name : "";
                                    cell.dataset.value = data[field]; // update dataset
                                });

                                row.querySelector(".edit-btn").style.display = "inline-block";
                                row.querySelector(".save-btn").style.display = "none";
                                alert("Item Updated Successfully!");
                            } else {
                                alert("Update failed!");
                            }
                        });
                });
            });

        </script>

        <script>
            document.querySelectorAll(".delete-btn").forEach(btn => {
                btn.addEventListener("click", function () {
                    const row = btn.closest("tr");
                    const id = row.dataset.id;

                    if (!confirm("Are you sure you want to disable this item?")) return;

                    fetch("../controllers/disable_item.php", {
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

                            alert("Item disabled successfully!");
                        } else {
                            alert("Failed to disable item!");
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert("An error occurred!");
                    });
                });
            });

        </script>

    </body>
</html>