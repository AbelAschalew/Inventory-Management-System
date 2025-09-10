<?php

    include '../models/UserClass.php';

    session_start();

    include '../models/StoreClass.php';

    echo "<h3>Create New Store Form Validater</h3>";

    $storename = $_POST['storeName'];
    $storelocation = $_POST['location'];
    $storedescription = $_POST['description'];
    $isactive = true;

    echo "<br><br>";
    echo "Store Name = ".$storename."<br>";
    echo "Store Location = ".$storelocation."<br>";
    echo "Store Description = ".$storedescription."<br>";
    echo "Is Active? = ".$isactive."<br>";

    // checking if storename is unique
    $isStorenameUnique = StoreClass::checkStorename($storename);
    if (!$isStorenameUnique) {
        $_SESSION['addnewstoreAction'] = "NOT";
        header("location: ../views/createnewstorepage.php");
        die();
    }

    $newStore = new StoreClass($isactive, $storelocation, $storedescription, $storename);

    // checking if the 'StoreClass' works properly
    echo "<br><br>";
    echo "Store Name = ".$newStore->getStorename()."<br>";
    echo "Store Location = ".$newStore->getStorelocation()."<br>";
    echo "Store Description = ".$newStore->getStoredescription()."<br>";
    echo "Is Active? = ".$newStore->getIsstoreactive()."<br>";

    // checking 'saveStore()' method of 'StoreClass'
    $newStore->saveStore();

    $_SESSION['addnewstoreAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Created New Store(".$storename.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();

    SystemLogClass::storeLog($logaction, $loguserid);

    header("location: ../views/createnewstorepage.php");

?>