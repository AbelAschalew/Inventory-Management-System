<?php

    include '../models/UserClass.php';

    session_start();

    echo "<h3>Edit Info Form Validater</h3>";

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    echo "<br><br>";
    echo "Fullname = ".$fullname."<br>";
    echo "Username = ".$username."<br>";
    echo "Email = ".$email."<br>";
    echo "Phone = ".$phone."<br>";

    $names = explode(" ", $fullname);
    $fname = $names[0] ?? '';
    $mname = $names[1] ?? '';
    $lname = $names[2] ?? '';

    echo "<br><br>";
    echo "First Name = ".$fname."<br>";
    echo "Middle Name = ".$mname."<br>";
    echo "Last Name = ".$lname."<br>";

    $userid = $_SESSION['loggedInUser']->getUserID();

    $editInfo = UserClass::editInfo($userid, $fname, $mname, $lname, $username, $email, $phone);

    if ($editInfo == true) {
        $_SESSION['editInfoFeedback'] = "SUCCESS";
        $_SESSION['loggedInUser']->setFirstname($fname);
        $_SESSION['loggedInUser']->setMiddlename($mname);
        $_SESSION['loggedInUser']->setLastname($lname);
        $_SESSION['loggedInUser']->setUsername($username);
        $_SESSION['loggedInUser']->setEmail($email);
        $_SESSION['loggedInUser']->setPhone($phone);
            include '../models/SystemLogClass.php';
            $logaction = "Edited His Personal Information";
            $loguserid = $_SESSION['loggedInUser']->getUserID();
            SystemLogClass::storeLog($logaction, $loguserid);
        header("location: ../views/editinfopage.php");
    } else {
        $_SESSION['editInfoFeedback'] = "FAIL";
        header("location: ../views/editinfopage.php");
    }

?>