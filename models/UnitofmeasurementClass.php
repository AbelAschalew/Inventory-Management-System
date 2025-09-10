<?php

    require_once '../config/DatabaseConnectionClass.php';

    class UnitofmeasurementClass {
        private $unitID;
        private $unitname;
        private $unitdescription;
        private $isunitactive;

        public function __construct ($unitname=null, $unitdescription=null, $isunitactive=true) {
            $this->unitname = $unitname;
            $this->unitdescription = $unitdescription;
            $this->isunitactive = $isunitactive;
        }

        public function getUnitID () {
            return $this->unitID;
        }
        public function setUnitID ($unitID) {
            $this->unitID = $unitID;
        }

        public function getUnitname () {
            return $this->unitname;
        }
        public function setUnitname ($unitname) {
            $this->unitname = $unitname;
        }

        public function getUnitdescription () {
            return $this->unitdescription;
        }
        public function setUnitdescription ($unitdescription) {
            $this->unitdescription = $unitdescription;
        }

        public function getIsunitactive () {
            return $this->isunitactive;
        }
        public function setIsunitactive ($isunitactive) {
            $this->isunitactive = $isunitactive;
        }

        // below is CRUD methods
        public function saveUnit () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "INSERT INTO tblunit (unitname, unitdescription, isunitactive) VALUES (?, ?, ?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $isunitactiveInt = $this->isunitactive ? 1 : 0;
            $stmt->bind_param("ssi", $this->unitname, $this->unitdescription, $isunitactiveInt);
            if ($stmt->execute()) {
                $this->unitID = $stmt->insert_id;
                echo "Unit Created Successfully with ID: ".$this->unitID;
            } else {
                echo "Unit Not Created Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function disableUnit ($unitID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblunit SET isunitactive=0 WHERE unitid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param("i", $unitID);
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }

        public static function updateUnit ($unitID, $unitname, $unitdescription) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblunit SET unitname=?, unitdescription=?, isunitactive=? WHERE unitid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $isunitactive = 1;
            $stmt->bind_param (
                "ssii",
                $unitname,
                $unitdescription,
                $isunitactive,
                $unitID
            );
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
        }

        public static function fetchUnitnameByID ($unitid) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT unitname FROM tblunit WHERE unitid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $unitid);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return null;
            } else {
                $row = $result->fetch_assoc();
                return $row['unitname'];
            }
        }

        public static function checkUnitnameunique ($unitname) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT * FROM tblunit WHERE unitname=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed :".$conn->error);
            }
            $stmt->bind_param("s", $unitname);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                echo "Unitname Already Exists!";
                return false;
            } else {
                echo "You have choosen unique unitname!";
                return true;
            }
        }

        public static function fetchUnitList () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT unitname, unitid FROM tblunit;";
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

        public static function fetchUnitsTable ($offset, $limit=5) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT unitid, unitname, unitdescription, isunitactive FROM tblunit WHERE isunitactive=1 LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $unitObjs = [];
            while ($row = $result->fetch_assoc()) {
                $unitObj = new UnitofmeasurementClass();
                $unitObj->unitID = $row['unitid'];
                $unitObj->unitname = $row['unitname'];
                $unitObj->unitdescription = $row['unitdescription'];
                $unitObj->isunitactive = $row['isunitactive'];
                $unitObjs[] = $unitObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $unitObjs;
        }

        public static function getTotalUnits () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tblunit WHERE isunitactive=1;";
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