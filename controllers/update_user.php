<?php

    include '../models/UserClass.php';
    include '../models/SystemLogClass.php';

    session_start();

    header('Content-Type: application/json');
    include '../models/UserClass.php';

    // Read JSON body
    $data = json_decode(file_get_contents('php://input'), true);

    if (!$data || !isset($data['id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    $id = $data['id'];
    $fullname = $data['fullname'];
    $username = $data['username'];
    $roleid = $data['rolename'];
    $email = $data['email'];
    $phone = $data['phone'];
    $userstatus = $data['userstatus'];

    $names = explode(" ", $fullname);
    $fname = $names[0] ?? '';
    $mname = $names[1] ?? '';
    $lname = $names[2] ?? '';

    $updated = UserClass::updateUser($id, $fname, $mname, $lname, $username, $roleid, $email, $phone, $userstatus);
  
    echo json_encode(['success' => $updated]);

    if ($updated) {
        $logaction = "Edited User(".$fullname.")";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
    }

?>