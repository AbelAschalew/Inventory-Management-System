<?php

    include '../models/UserClass.php';
    include '../models/SystemLogClass.php';

    session_start();

    header('Content-Type: application/json');

    include '../models/CategoryClass.php';

        $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    $id = $data['id'];
    $categoryname = $data['categoryname'];
    $categorydescription = $data['categorydescription'];

    $updated = CategoryClass::updateCategory($id, $categoryname, $categorydescription);

    echo json_encode(['success' => $updated]);

    if ($updated) {
        $logaction = "Edited Category(".$categoryname.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>