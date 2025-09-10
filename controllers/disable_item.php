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

    $disabled = ItemClass::disableItem($id);

    

    echo json_encode(['success' => $disabled]);

    if ($disabled) {
        $itemname = ItemClass::fetchItemnameByID($id);
        $logaction = "Disabled Item(".$itemname.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>