<?php

    include '../models/UserClass.php';

    session_start();

    include '../models/CategoryClass.php';
    include '../models/UnitofmeasurementClass.php';
    include '../models/ItemClass.php';

    echo "<h3>Item Registration Form Validater</h3>";

    $itemname = $_POST['itemname'];
    $categoryid = $_POST['category'];
    $unitid = $_POST['unit'];
    $itemdescription = $_POST['description'];
    $reorderlevel = $_POST['reorderlevel'];
    $categoryname = CategoryClass::fetchCategorynameByID($categoryid);
    $unitname = UnitofmeasurementClass::fetchUnitnameByID($unitid);
    $isitemactive = true;
    // itemtype & itemprice has been dropped from database

    echo "<br><br>";
    echo "Item Name = ".$itemname."<br>";
    echo "Category ID = ".$categoryid."<br>";
    echo "Category Name = ".$categoryname."<br>";
    echo "Unit ID = ".$unitid."<br>";
    echo "Unit Name = ".$unitname."<br>";
    echo "Item Description = ".$itemdescription."<br>";
    echo "Reorder Level = ".$reorderlevel."<br>";
    echo "Is Item Active? = ".$isitemactive."<br>";

    // checking if itemname is unique
    $isItemnameUnique = ItemClass::checkItemname($itemname);
    if (!$isItemnameUnique) {
        $_SESSION['addnewitemAction'] = "NOT";
        header("location: ../views/itemregistrationpage.php");
        die();
    }

    $newItem = new ItemClass($categoryid, $unitid, $itemdescription, $reorderlevel, $itemname, $isitemactive);

    // checking if 'ItemClass' works properly
    echo "<br><br>";
    echo "Checking 'ItemClass'<br>";
    echo "Item Name = ".$newItem->getItemname()."<br>";
    echo "Category ID = ".$newItem->getCategoryID()."<br>";
    echo "Unit ID = ".$newItem->getUnitofmeasurementID()."<br>";
    echo "Item Description = ".$newItem->getItemdescription()."<br>";
    echo "Reorder Level = ".$newItem->getReorderlevel()."<br>";
    echo "Is Item Active? = ".$newItem->getIsitemactive()."<br>";

    // checking 'saveItem()' method of 'ItemClass'
    $newItem->saveItem();

    $_SESSION['addnewitemAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Registered New Item(".$itemname.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();

    echo $logaction.", ".$loguserid."<br>";

    SystemLogClass::storeLog($logaction, $loguserid);


    header("location: ../views/itemregistrationpage.php");

?>