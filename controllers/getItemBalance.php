<?php
    include '../models/StockBalanceClass.php';
    include '../models/ItemClass.php';

    header('Content-Type: application/json');

    if (isset($_POST['itemname'])) {
        $itemname = trim($_POST['itemname']);
        if ($itemname === "") {
            echo json_encode([
                "success" => false,
                "message" => "Empty item name"
            ]);
            exit;
        }
        $doitemexist = ItemClass::checkItemnameExist($itemname);
        if (!$doitemexist) {
            echo json_encode([
                "success" => false,
                "message" => "Item does not exist"
            ]);
            exit;
        }
        $itemid = ItemClass::fetchItemIDbyName($itemname);
        if (!$itemid) {
            echo json_encode([
                "success" => false,
                "message" => "Item ID not found"
            ]);
            exit;
        }
        $itembalance = StockBalanceClass::fetchQuantityByID($itemid);

        echo json_encode(["success"=>true,"itembalance"=>$itembalance]);
        exit();
    }

    echo json_encode([
        "success" => false,
        "message" => "Invalid request"
    ]);

?>