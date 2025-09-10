<?php
    session_start();

    include '../models/UserClass.php';

    echo "<h3>Login Form Validater</h3>";

    $username = $_POST['username'];
    echo "Username = ".$username."<br>";
    $password = $_POST['password'];
    echo "Password = ".$password."<br>";

    // below is to try the 'authenticateUser()' method from the 'UserClass'
    $authentication =  UserClass::authenticateUser($username, $password);

    if ($authentication == false) {
        echo "Login Failed!!";
        $_SESSION['userLoggedin'] = "FALSE";
        header("location: ../views/loginpage.php");
    } else {
        echo "<br>Login Successful!!<br><br>";
        $_SESSION['userLoggedin'] = "TRUE";
        $loggedinUser = new UserClass();
        $loggedinUser->setUserID($authentication['userid']);
        echo "User ID = ".$loggedinUser->getUserID()."<br>";
        $loggedinUser->setKeyword($authentication['keyword']);
        echo "Keyword = ".$loggedinUser->getKeyword()."<br>";
        $loggedinUser->setUserpassword($authentication['userpassword']);
        echo "User Password = ".$loggedinUser->getUserpassword()."<br>";
        $loggedinUser->setUserstatus($authentication['userstatus']);
        echo "User Status = ".$loggedinUser->getUserstatus()."<br>";
        $loggedinUser->setFirstname($authentication['fname']);
        echo "First Name = ".$loggedinUser->getFirstname()."<br>";
        $loggedinUser->setMiddlename($authentication['mname']);
        echo "Middle Name = ".$loggedinUser->getMiddlename()."<br>";
        $loggedinUser->setLastname($authentication['lname']);
        echo "Last Name = ".$loggedinUser->getLastname()."<br>";
        $loggedinUser->setEmail($authentication['email']);
        echo "Email = ".$loggedinUser->getEmail()."<br>";
        $loggedinUser->setUsername($authentication['username']);
        echo "Username = ".$loggedinUser->getUsername()."<br>";
        $loggedinUser->setPhone($authentication['phone']);
        echo "Phone = ".$loggedinUser->getPhone()."<br>";
        $loggedinUser->setRoleID($authentication['roleid']);
        echo "Role ID = ".$loggedinUser->getRoleID()."<br>";
        $_SESSION['loggedInUser'] = $loggedinUser;
        $_SESSION['allow'] = "YES";

        include '../models/SystemLogClass.php';
        $logaction = "Logged In";
        $loguserid = $_SESSION['loggedInUser']->getUserID();

        SystemLogClass::storeLog($logaction, $loguserid);

        if ($_SESSION['loggedInUser']->RoleID = 1) {
            header("location: ../views/admindashboardpage.php");
        }
    }

?>