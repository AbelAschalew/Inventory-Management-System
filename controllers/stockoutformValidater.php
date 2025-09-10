<?php

    include '../models/UserClass.php';

    session_start();

    include '../models/StockTransactionClass.php';
    include '../models/ItemClass.php';
    include '../models/StoreClass.php';
    include '../models/StockBalanceClass.php';

    $itemname = $_POST['itemname'];
    $storeid = $_POST['store'];
    $currentitembalance = $_POST['itembalance']; // not neccessarily needed ??
    $quantity = $_POST['quantity'];
    $reference = $_POST['issuedordept'];
    $remarks = $_POST['purpose'];

    // checking the form row data
    echo "<br><br>";
    echo "------- Row form data below ---------<br>";
    echo "Item Name = ".$itemname."<br>";
    echo "Store ID = ".$storeid."<br>";
    echo "Current Item Balance ?= ".$currentitembalance."</br>";
    echo "Quantity = ".$quantity."<br>";
    echo "Issued to/Department = ".$reference."<br>";
    echo "Remarks/Purpose = ".$remarks."<br>";

    // checking if item name exists
    $doesItemnameExist = ItemClass::checkItemnameExist($itemname);
    if (!$doesItemnameExist) {
        $_SESSION['newstockoutAction'] = "INVALID";
        header("location: ../views/stockoutpage.php");
        die("Invalid Item Name!!");
    }

    if ($currentitembalance == 0) {
        $_SESSION['newstockoutAction'] = "ZERO";
        header("location: ../views/stockoutpage.php");
        die("Current Item Balance is Zero!!");
    }

    // fetching itemID by itemname
    $itemid = ItemClass::fetchItemIDbyName($itemname);

    echo "<br><br>";
    echo "Item ID = ".$itemid."<br>";

    // checking if stockout made item below reorderlevel
    $reorderlevel = ItemClass::getReorderlevelByItemID($itemid);
    echo "<br><br>";
    echo "Reorder Level = ".$reorderlevel."<br>";
    $newquantity = $currentitembalance - $quantity;
    if ($newquantity <= $reorderlevel) {
        $_SESSION['stockoutBelow'] = "YES";
    }

    if ($quantity > $currentitembalance) {
        $_SESSION['morethanquantity'] = "Yes";
        header("location: ../views/stockoutpage.php");
        //die("morethanquantity");
    }

    // below is updating the stockbalance quantity & itemtotalprice
    $balanceid = StockBalanceClass::fetchBalanceIDbyItemID($itemid);
    echo "<br>Balance ID = ".$balanceid."<br>";
    $itemaverageprice = ItemClass::fetchAvgpriceByID($itemid);
    echo "<br>Item Average Price = ".$itemaverageprice."<br>";
    $newtotalprice = $newquantity * $itemaverageprice;
    echo "<br>New Total Price = ".$newtotalprice."<br><br>";
    StockBalanceClass::updateBalance($balanceid, $newquantity, $newtotalprice);

    // getting the userid who performed the stockin technically it's the loggedin user
    echo "<br><br>";
    $userid = $_SESSION['loggedInUser']->getUserID();
    echo "<br> User ID = ".$userid."<br>";

    $transactiontype = "stockout";

    // below is saving the stockin transaction in database after creating the transaction object
    $newTransaction = new StockTransactionClass($storeid, $userid, $transactiontype, $quantity, $remarks, $itemid, $reference);
    $newTransaction->saveTransaction();

    $_SESSION['newstockoutAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Performed Stock-Out(".$itemname.": quantity = ".$quantity.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();
    SystemLogClass::storeLog($logaction, $loguserid);

    header("location: ../views/stockOutpage.php");

?>