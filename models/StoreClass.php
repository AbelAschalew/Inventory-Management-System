<?php

    require_once '../config/DatabaseConnectionClass.php';

    class StoreClass {
        private $storeID;
        private $isstoreactive; // this is a boolean
        private $storelocation;
        private $storedescription;
        private $storename;

        public function __construct ($isstoreactive=1, $storelocation=null, $storedescription=null, $storename=null) {
            // $storeID (debatable)
            $this->isstoreactive = $isstoreactive;
            $this->storelocation = $storelocation;
            $this->storedescription = $storedescription;
            $this->storename = $storename;
        }


        public function getStoreID () {
            return $this->storeID;
        }
        public function setStoreID ($storeID) {
            $this->storeID = $storeID;
        }

        public function getisstoreactive () {
            return $this->isstoreactive;
        }
        public function setisstoreactive ($isstoreactive) {
            $this->isstoreactive = $isstoreactive;
        }

        public function getStorelocation () {
            return $this->storelocation;
        }
        public function setStorelocation ($storelocation) {
            $this->storelocation = $storelocation;
        }

        public function getStoredescription () {
            return $this->storedescription;
        }
        public function setStoredescription ($storedescription) {
            $this->storedescription = $storedescription;
        }

        public function getStorename () {
            return $this->storename;
        }
        public function setStorename ($storename) {
            $this->storename = $storename;
        }

        // below is CRUD methods

        public function saveStore () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("Connection Failed!!");
            }
            $sqlQuery = "INSERT INTO tblstore (storename, storelocation, storedescription, isstoreactive) VALUES (?, ?, ?, ?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die ("Prepare Failed: ".$conn->error);
            }
            $isstoreactiveInt = $this->isstoreactive ? 1 : 0;
            $stmt->bind_param(
                "sssi",
                $this->storename,
                $this->storelocation,
                $this->storedescription,
                $isstoreactiveInt
            );
            if ($stmt->execute()) {
                $this->storeID = $stmt->insert_id;
                echo "Store Created Successfully! With ID = ".$this->storeID;
            } else {
                echo "Store Not Created Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function disableStore ($storeID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblstore SET isstoreactive=0 WHERE storeid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param("i", $storeID);
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }

        public static function updateStore ($storeID, $storename, $storelocation, $storedescription) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblstore SET storename=?, storelocation=?, storedescription=?, isstoreactive=? WHERE storeid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $isstoreactive = 1;
            $stmt->bind_param(
                "sssii",
                $storename,
                $storelocation,
                $storedescription,
                $isstoreactive,
                $storeID
            );
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }

        public static function checkStorename ($storename) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("Connection Failed!!");
            }
            $sqlQuery = "SELECT * FROM tblstore WHERE storename=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("s", $storename);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                echo "Storename Already Exist!!";
                $stmt->close();
                $conn->close();
                return false;
            } else {
                echo "You have choosen a unique storename!!";
                $stmt->close();
                $conn->close();
                return true;
            }
        }

        public static function fetchStoresTable($offset, $limit=5) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT storeid, storename, storelocation, isstoreactive, storedescription FROM tblstore WHERE isstoreactive=1 LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $storeObjs = [];
            while ($row = $result->fetch_assoc()) {
                $storeObj = new StoreClass();
                $storeObj->storeID = $row['storeid'];
                $storeObj->storename = $row['storename'];
                $storeObj->storelocation = $row['storelocation'];
                $storeObj->isstoreactive = $row['isstoreactive'];
                $storeObj->storedescription = $row['storedescription'];
                $storeObjs[] = $storeObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $storeObjs;
        }

        public static function getTotalStores () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tblstore WHERE isstoreactive=1;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        public static function fetchStoreList () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT storeid, storename FROM tblstore WHERE isstoreactive=1;";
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

        public static function getTotalStoreCount () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(storeid) AS totalStoreCount FROM tblstore";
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
                if ($row['totalStoreCount'] == null) {
                    return 0;
                }
                return $row['totalStoreCount'];
            }
        }

        public static function fetchStorenameByID ($storeID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT storename FROM tblstore WHERE storeid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $storeID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return 'Not Set';
            } else {
                $row = $result->fetch_assoc();
                return $row['storename'];
            }
        }

    }
?>