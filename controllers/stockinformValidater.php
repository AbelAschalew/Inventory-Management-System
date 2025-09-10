<?php
    include '../models/UserClass.php';

    session_start();

    include '../models/StockTransactionClass.php';
    include '../models/ItemClass.php';
    include '../models/StoreClass.php';
    include '../models/StockBalanceClass.php';

    $itemname = $_POST['itemname'];
    $storeid = $_POST['store'];
    $singleprice = $_POST['singleprice'];
    $quantity = $_POST['quantity'];
    $reference = $_POST['reference'];
    $remarks = $_POST['remarks'];

    // checking the form row data
    echo "<br><br>";
    echo "------- Row form data below ---------<br>";
    echo "Item Name = ".$itemname."<br>";
    echo "Store ID = ".$storeid."<br>";
    echo "Single Unit Price = ".$singleprice."<br>";
    echo "Quantity = ".$quantity."<br>";
    echo "Supplier = ".$reference."<br>";
    echo "Remarks = ".$remarks."<br>";


    // checking if item name exists
    $doesItemnameExist = ItemClass::checkItemnameExist($itemname);
    if (!$doesItemnameExist) {
        $_SESSION['newstockinAction'] = "INVALID";
        header("location: ../views/stockinpage.php");
        die("Invalid Item Name!!");
    }

    // fetching itemID by itemname
    $itemid = ItemClass::fetchItemIDbyName($itemname);

    echo "<br><br>";
    echo "Item ID = ".$itemid."<br>";

    // below is calculating the average price
    $oldquantity = StockBalanceClass::fetchQuantityByID($itemid);
    echo "<br><br>";
    echo "Old Quantity = ".$oldquantity."<br>";
    $oldaverageprice = ItemClass::fetchAvgpriceByID($itemid);
    echo "Old Average Price = ".$oldaverageprice."<br>";
    $newquantity = $quantity;
    echo "New Quantity = ".$newquantity."<br>";
    $newprice = $singleprice;
    echo "New Price = ".$newprice."<br>";
    $newaverageprice = (($oldquantity*$oldaverageprice) + ($newquantity*$newprice)) / ($oldquantity+$newquantity);
    echo "<br>NEW AVERAGE PRICE = ".$newaverageprice."<br>";
    $newaverageprice = round($newaverageprice,2);

    // below I am trying to update the averageprice of the corresponding item
    ItemClass::updateItemAverageprice($itemid, $newaverageprice);

    // below I am updating the StockBalance quantity
    $doesBalancerecordExist = StockBalanceClass::checkRecordExistByItemID($itemid);
    echo "<br><br>";
    if (!$doesBalancerecordExist) {
        echo "No balance record found for the item!";
        // below I am creating a new balance record for the item
        $newBalance = new StockBalanceClass($itemid, $storeid, $newquantity);
        $newBalance->saveStockbalance();
    } else {
        $balanceid = StockBalanceClass::fetchBalanceIDbyItemID($itemid);
        echo "<br>Balance ID = ".$balanceid."<br><br>";
        $totalquantity = $newquantity + $oldquantity;
        $newsumprice = $newprice * $newquantity;
        $oldtotalprice = StockBalanceClass::fetchTotalpriceByBalanceID($balanceid);
        $totalprice = $oldtotalprice + $newsumprice;
        echo "Old Total Price = ".$oldtotalprice."<br>";
        StockBalanceClass::updateBalance($balanceid, $totalquantity, $totalprice);
    }

    // getting the userid who performed the stockin technically it's the loggedin user
    $userid = $_SESSION['loggedInUser']->getUserID();
    echo "<br> User ID = ".$userid."<br>";

    $transactiontype = "stockin";

    // below is saving the stockin transaction in database after creating the transaction object
    $newTransaction = new StockTransactionClass($storeid, $userid, $transactiontype, $quantity, $remarks, $itemid, $reference);
    $newTransaction->saveTransaction();

    $_SESSION['newstockinAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Performed Stock-In(".$itemname.": quantity = ".$quantity.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();
    SystemLogClass::storeLog($logaction, $loguserid);

    header("location: ../views/stockinpage.php");

?>