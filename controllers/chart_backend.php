<?php
    include '../models/ItemClass.php';
    include '../models/StockBalanceClass.php';

    $items = [];
    $quantities = [];

    $itemobjs = ItemClass::fetchAllItems();
    $totalitems = ItemClass::getTotalItems();

    for ($i=0; $i<$totalitems; $i++) {
        $items[] = $itemobjs[$i]->getItemname();
        $quantities[] = StockBalanceClass::fetchQuantityByID($itemobjs[$i]->getItemID());
    }

    echo json_encode([
        "labels" => $items,
        "data" => $quantities
    ]);
?>