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
    $storename = $data['storename'];
    $storelocation = $data['storelocation'];
    $storedescription = $data['storedescription'];

    $updated = StoreClass::updateStore($id, $storename, $storelocation, $storedescription);

    echo json_encode(['success' => $updated]);

    if ($updated) {
        $logaction = "Edited Store(".$storename.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>