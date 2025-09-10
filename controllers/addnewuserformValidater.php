<?php

    include '../models/UserClass.php';

    session_start();

    echo "<h3>Add New User Form Validater</h3>";

    $fullname = $_POST['fullName'];
    echo "Full Name = ".$fullname."<br>";
    $username = $_POST['username'];
    echo "Username = ".$username."<br>";
    $email = $_POST['email'];
    echo "Email = ".$email."<br>";
    $password = $_POST['password'];
    echo "Password = ".$password."<br>";
    $keyword = $_POST['recoveryKeyword'];
    echo "Keyword = ".$keyword."<br>";
    $role = $_POST['role'];
    echo "Role = ".$role."<br>";
    $phone = $_POST['phoneNumber'];
    echo "Phone Number = ".$phone."<br>";
    $userstatus = "Active";
    echo "Status = ".$userstatus."<br>";

    $names = explode(" ",$fullname);
    $fname = $names[0];
    $mname = $names[1];
    $lname = $names[2];
    echo "<br><br>";
    echo "First Name = ".$fname."<br>";
    echo "Middle Name = ".$mname."<br>";
    echo "Last Name = ".$lname."<br>";

    $roleid;
    if ($role == "admin") {
        $roleid = 1;
    } else {
        $roleid = 2;
    }

    // checking if username is unique
    $isUsernameUnique = UserClass::checkUsernameunique($username);
    if (!$isUsernameUnique = UserClass::checkUsernameunique($username)) {
        $_SESSION['addnewuserAction'] = "NOT";
        header("location: ../views/addnewuserpage.php");
        die();
    }

    $newUser = new UserClass(null,$keyword,$password,$userstatus,$fname,$mname,$lname,$email,$username,$phone,$roleid);

    //checking if the UserClass works properly
    echo "<br><br>";
    echo "Checking 'UserClass'<br>";
    echo "User ID = ".$newUser->getUserID()."<br>";
    echo "Keyword = ".$newUser->getKeyword()."<br>";
    echo "User Password = ".$newUser->getUserpassword()."<br>";
    echo "User Status = ".$newUser->getUserstatus()."<br>";
    echo "First Name = ".$newUser->getFirstname()."<br>";
    echo "Middle Name = ".$newUser->getMiddlename()."<br>";
    echo "Last Name = ".$newUser->getLastname()."<br>";
    echo "Email = ".$newUser->getEmail()."<br>";
    echo "Username = ".$newUser->getUsername()."<br>";
    echo "Phone Number = ".$newUser->getPhone()."<br>";
    echo "Role ID = ".$newUser->getRoleID()."<br>";

    // checking 'saveUser()' method of 'UserClass'
    $newUser->saveUser();

    $_SESSION['addnewuserAction'] = "OK";

    include '../models/SystemLogClass.php';
    $logaction = "Added New User(".$fullname.")";
    $loguserid = $_SESSION['loggedInUser']->getUserID();

    SystemLogClass::storeLog($logaction, $loguserid);

    header("location: ../views/addnewuserpage.php");

?>