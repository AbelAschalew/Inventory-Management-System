<?php

    require_once '../config/DatabaseConnectionClass.php';

    class UserClass {
        private $userID;
        private $keyword;
        private $userpassword;
        private $userstatus;
        private $firstname;
        private $middlename;
        private $lastname;
        private $email;
        private $username;
        private $phone;
        private $roleID;

        // constructor method

        public function __construct ($userID=null,$keyword=null, $userpassword=null, $userstatus=null, $firstname=null, $middlename=null, $lastname=null, $email=null, $username=null, $phone=null, $roleID=null) {
            $this->userID = $userID;
            $this->keyword = $keyword;
            $this->userpassword = $userpassword;
            $this->userstatus = $userstatus;
            $this->firstname = $firstname;
            $this->middlename = $middlename;
            $this->lastname = $lastname;
            $this->email = $email;
            $this->username = $username;
            $this->phone = $phone;
            $this->roleID = $roleID; 
        }

        // getter & setter methods

        public function getUserID () {
            return $this->userID;
        }
        public function setUserID ($userID) {
            $this->userID = $userID;
        }

        public function getKeyword () {
            return $this->keyword;
        }
        public function setKeyword ($keyword) {
            $this->keyword = $keyword;
        }

        public function getUserpassword () {
            return $this->userpassword;
        }
        public function setUserpassword ($userpassword) {
            $this->userpassword = $userpassword;
        }

        public function getUserstatus () {
            return $this->userstatus;
        }
        public function setUserstatus ($userstatus) {
            $this->userstatus = $userstatus;
        }

        public function getFirstname () {
            return $this->firstname;
        }
        public function setFirstname ($firstname) {
            $this->firstname = $firstname;
        }

        public function getMiddlename () {
            return $this->middlename;
        }
        public function setMiddlename ($middlename) {
            $this->middlename = $middlename;
        }

        public function getLastname () {
            return $this->lastname;
        }
        public function setLastname ($lastname) {
            $this->lastname = $lastname;
        }

        public function getEmail () {
            return $this->email;
        }
        public function setEmail ($email) {
            $this->email = $email;
        }

        public function getUsername () {
            return $this->username;
        }
        public function setUsername ($username) {
            $this->username = $username;
        }

        public function getPhone () {
            return $this->phone;
        }
        public function setPhone ($phone) {
            $this->phone = $phone;
        }

        public function getRoleID () {
            return $this->roleID;
        }
        public function setRoleID ($roleID) {
            $this->roleID = $roleID;
        }

        // business logic methods

        public static function authenticateUser($username, $password) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "SELECT *FROM tbluser WHERE username=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['userpassword'])) {
                    return $user;
                }
            }
            return false;
        }

        public static function changePassword($userid, $newpassword) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $newpasswordHashed = password_hash($newpassword, PASSWORD_DEFAULT);
            $sqlQuery = "UPDATE tbluser SET userpassword=? WHERE userid=?";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                echo "Error Prepare Failed: ".$conn->error;
                return false;
            }
            $stmt->bind_param("si",$newpasswordHashed,$userid);
            if ($stmt->execute()) {
                echo "Password Changed Successfully!";
                return true;
            } else {
                echo "Failed to Change Password!";
                return false;
            }
        }

        public static function editInfo ($userID,$fname, $mname, $lname, $username, $email, $phone) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tbluser SET fname=?, mname=?, lname=?, username=?, email=?, phone=? WHERE userid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                echo "Error Prepare Failed: ".$conn->error;
                return false;
            }
            $stmt->bind_param (
                "ssssssi",
                $fname,
                $mname,
                $lname,
                $username,
                $email,
                $phone,
                $userID
            );
            if ($stmt->execute()) {
                echo "Info Edited Successfully!";
                return true;
            } else {
                echo "Failed to Edit Info!";
                return false;
            }
        }

        // CRUD classes below
        public function saveUser () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $hashedPassword = password_hash($this->userpassword, PASSWORD_DEFAULT);
            $sqlQuery = "INSERT INTO tbluser (keyword, userpassword, userstatus, fname, mname, lname, email, username, phone, roleid) VALUES (?,?,?,?,?,?,?,?,?,?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param (
                "sssssssssi",
                $this->keyword,
                $hashedPassword,
                $this->userstatus,
                $this->firstname,
                $this->middlename,
                $this->lastname,
                $this->email,
                $this->username,
                $this->phone,
                $this->roleID
            );
            if ($stmt->execute()) {
                $this->userID = $stmt->insert_id;
                echo "User Saved Successfully with ID: ".$this->userID;
            } else {
                echo "User Not Saved Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function updateUser ($userID, $fname, $mname, $lname, $username, $roleID, $email, $phone, $userstatus) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tbluser SET fname=?, mname=?, lname=?, username=?, roleid=?, email=?, phone=?, userstatus=? WHERE userid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param (
                "ssssisssi",
                $fname,
                $mname,
                $lname,
                $username,
                $roleID,
                $email,
                $phone,
                $userstatus,
                $userID
            );
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }
        
        public static function checkUsernameunique ($username) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT * FROM tbluser WHERE username=?;";
            $stmt = $conn->prepare($sqlQuery);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                echo "Username Already Exists!";
                return false;
            } else {
                echo "You have choosen unique username!";
                return true;
            }
        }

        public static function fetchUsersTable ($offset, $limit=5) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT userid, userstatus, fname, mname, lname, email, username, phone, roleid FROM tbluser LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $userObjs = [];
            while ($row = $result->fetch_assoc()) {
                $userObj = new UserClass();
                $userObj->userID = $row['userid'];
                $userObj->userstatus = $row['userstatus'];
                $userObj->firstname = $row['fname'];
                $userObj->middlename = $row['mname'];
                $userObj->lastname = $row['lname'];
                $userObj->email = $row['email'];
                $userObj->username = $row['username'];
                $userObj->phone = $row['phone'];
                $userObj->roleID = $row['roleid'];
                $userObjs[] = $userObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $userObjs;
        }

        public static function getTotalUsers () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tbluser";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        public static function fetchRolenameByID ($roleID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT rolename FROM tblrole WHERE roleid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $roleID);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['rolename'];
        }

        public static function fetchUserFullnameByID ($userID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT fname, mname, lname FROM tbluser WHERE userid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $userID);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            $fullname = $row['fname']." ".$row['mname']." ".$row['lname'];
            return $fullname;
        }

        public static function getTotalStoremanCount () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(userid) AS totalStoremanCount FROM tbluser WHERE roleid=2;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            if ($result->num_rows < 1) {
                return -1;
            } else {
                if ($row['totalStoremanCount'] == null) {
                    return 0;
                }
                return $row['totalStoremanCount'];
            }
        }

    }
?>