<?php

    include '../models/UserClass.php';
    include '../models/SystemLogClass.php';

    session_start();

    header('Content-Type: application/json');

    include '../models/StoreClass.php';

    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    $id = $data['id'];

    $disabled = StoreClass::disableStore($id);

    echo json_encode(['success' => $disabled]);

    if ($disabled) {
        $storename = StoreClass::fetchStorenameByID($id);
        $logaction = "Disabled Store(".$storename.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>