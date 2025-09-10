<?php

    include '../models/UserClass.php';
    include '../models/SystemLogClass.php';

    session_start();

    header('Content-Type: application/json');

    include '../models/UnitofmeasurementClass.php';

        $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    $id = $data['id'];
    $unitname = $data['unitname'];
    $unitdescription = $data['unitdescription'];

    $updated = UnitofmeasurementClass::updateUnit($id, $unitname, $unitdescription);

    echo json_encode(['success' => $updated]);

    if ($updated) {
        $logaction = "Edited Unit(".$unitname.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>