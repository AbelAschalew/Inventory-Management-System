<?php
include '../models/UserClass.php';
include '../models/CategoryClass.php';
include '../models/SystemLogClass.php';

session_start();

header('Content-Type: application/json');

// Get JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Validate input
if (!$data || !isset($data['id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}

$id = $data['id'];

// Disable category
$disabled = CategoryClass::disableCategory($id);

// Log action only if successful


echo json_encode(['success' => $disabled]);

if ($disabled) {
    $categoryname = CategoryClass::fetchCategorynameByID($id);
    $logaction = "Disabled category(".$categoryname.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();
    SystemLogClass::storeLog($logaction, $loguserid);
}

?>