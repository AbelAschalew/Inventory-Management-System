<?php

    include '../models/UserClass.php';
    include '../models/SystemLogClass.php';

    session_start();

    header('Content-Type: application/json');
    include '../models/ItemClass.php';

    // Read JSON body
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    $id = $data['id'];
    $itemname = $data['itemname'] ?? '';
    $itemdescription = $data['itemdescription'] ?? '';
    $categoryid = $data['categoryid'] ?? '';
    $unitid = $data['unitid'] ?? '';
    $reorderlevel = $data['reorderlevel'] ?? '';
    $avgprice = $data['avgprice'] ?? 0;

    $updated = ItemClass::updateItem($id, $itemname, $reorderlevel, $itemdescription, $unitid, $categoryid, $avgprice);

    echo json_encode(['success' => $updated]);

    if ($updated) {
        $logaction = "Edited Item(".$itemname.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>