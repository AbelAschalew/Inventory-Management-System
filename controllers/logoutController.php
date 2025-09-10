<?php

    include '../models/UserClass.php';

    session_start();

    include '../models/SystemLogClass.php';
    $logaction = "Logged Out";
    $loguserid = $_SESSION['loggedInUser']->getUserID();

    SystemLogClass::storeLog($logaction, $loguserid);

    session_destroy();
    header("location: ../views/index.php");
?>