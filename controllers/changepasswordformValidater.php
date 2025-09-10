<?php
    require '../models/UserClass.php';

    session_start();

    echo "<h3>Change Password Form Validater</h3>";

    $currentpassword = $_POST['currentpassword'];
    $newpassword = $_POST['newpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    echo "<br><br>";
    echo "Current Password = ".$currentpassword."<br>";
    echo "New Password = ".$newpassword."<br>";
    echo "Confirm Password = ".$confirmpassword."<br>";

    $hashedPassword = $_SESSION['loggedInUser']->getUserpassword();

    if (!password_verify($currentpassword, $hashedPassword)) {
        $_SESSION['changePswdFeedback'] = "INVALID";
        header("location: ../views/changepasswordpage.php");
        die();
    }

    echo "<br><br>";
    $userid = $_SESSION['loggedInUser']->getUserID();

    $changePswd = UserClass::changePassword($userid,$newpassword);

    if ($changePswd == true) {
        $_SESSION['changePswdFeedback'] = "SUCCESS";
        include '../models/SystemLogClass.php';
        $logaction = "Changed His Password";
        $loguserid = $_SESSION['loggedInUser']->getUserID();
        SystemLogClass::storeLog($logaction, $loguserid);
        header("location: ../views/changepasswordpage.php");
    } else {
        $_SESSION['changePswdFeedback'] = "FAIL";
        header("location: ../views/changepasswordpage.php");
    }

?>