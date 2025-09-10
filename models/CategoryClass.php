<?php

    require_once '../config/DatabaseConnectionClass.php';

    class CategoryClass {
        private $categoryID;
        private $categoryname;
        private $categorydescription;
        private $iscategoryactive;

        // constructor here

        public function __construct ($categoryname=null, $categorydescription=null, $iscategoryactive=true) {
            //$this->categoryID = $categoryID;
            $this->categoryname = $categoryname;
            $this->categorydescription = $categorydescription;
            $this->iscategoryactive = $iscategoryactive;
        }


        // below is setter & getter methods
        
        public function getCategoryID () {
            return $this->categoryID;
        }
        public function setCategoryID ($categoryID) {
            $this->categoryID = $categoryID;
        }

        public function getCategoryname () {
            return $this->categoryname;
        }
        public function setCategoryname ($categoryname) {
            return $this->categoryname;
        }

        public function getCategorydescription () {
            return $this->categorydescription;
        }
        public function setCategorydescription ($categorydescription) {
            $this->categorydescription = $categorydescription;
        }

        public function getIscategoryactive() {
            return $this->iscategoryactive;
        }
        public function setIscategoryactive ($iscategoryactive) {
            $this->iscategoryactive = $iscategoryactive;
        }

        // below CRUD methods
        public function saveCategory () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "INSERT INTO tblcategory (categoryname, categorydescription, iscategoryactive) VALUES(?,?,?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $iscategoryactiveInt = $this->iscategoryactive ? 1 : 0;
            $stmt->bind_param("ssi", $this->categoryname, $this->categorydescription, $iscategoryactiveInt);
            if ($stmt->execute()) {
                $this->categoryID = $stmt->insert_id;
                echo "Category Saved Successfully with ID: ".$this->categoryID;
            } else {
                echo "User Not Saved Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function disableCategory ($categoryID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblcategory SET iscategoryactive=0 WHERE categoryid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param("i", $categoryID);
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }

        public static function updateCategory ($categoryID, $categoryname, $categorydescription) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblcategory SET categoryname=?, categorydescription=?, iscategoryactive=? WHERE categoryid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $iscategoryactive = 1;
            $stmt->bind_param(
                "ssii",
                $categoryname,
                $categorydescription,
                $iscategoryactive,
                $categoryID
            );
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }

        public static function fetchCategorynameByID ($categoryid) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT categoryname FROM tblcategory WHERE categoryid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $categoryid);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return null;
            } else {
                $row = $result->fetch_assoc();
                return $row['categoryname'];
            }
        }

        public static function checkCategoryname($categoryname) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT *FROM tblcategory WHERE categoryname=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("s",$categoryname);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                echo "Category Already Exists!";
                return false;
            } else {
                echo "You have choosen unique categoryname!";
                return true;
            }
        }

        // below is for populating the category dropdown list in 'Register Item Form'
        public static function fetchCategoryList () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT categoryid, categoryname FROM tblcategory WHERE iscategoryactive=1;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return null;
            } else {
                return $result;
            }
        }

        public static function fetchCategoriesTable ($offset, $limit=5) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT categoryid, categoryname, categorydescription, iscategoryactive FROM tblcategory WHERE iscategoryactive=1 LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $categoryObjs = [];
            while ($row = $result->fetch_assoc()) {
                $categoryObj = new CategoryClass();
                $categoryObj->categoryID = $row['categoryid'];
                $categoryObj->categoryname = $row['categoryname'];
                $categoryObj->categorydescription = $row['categorydescription'];
                $categoryObj->iscategoryactive = $row['iscategoryactive'];
                $categoryObjs[] = $categoryObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $categoryObjs;
        }

        public static function getTotalCategories () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tblcategory WHERE iscategoryactive=1;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['total'];
        }

    }
?>