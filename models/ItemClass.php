
<?php

    // here I need to require on include class files that is used in this file
    require_once '../config/DatabaseConnectionClass.php';


    class ItemClass {
        private $itemID;
        private $categoryID;
        private $unitofmeasurementID;
        private $itemdescription;
        private $reorderlevel;
        private $itemname;
        private $isitemactive;
        private $itemaverageprice;
        

        // constructor here

        public function __construct ($categoryID=null, $unitofmeasurementID=null, $itemdescription=null, $reorderlevel=null, $itemname=null, $isitemactive=null) {
            $this->categoryID = $categoryID;
            $this->unitofmeasurementID = $unitofmeasurementID;
            $this->itemdescription = $itemdescription;
            $this->reorderlevel = $reorderlevel;
            $this->itemname = $itemname;
            $this->isitemactive = $isitemactive;
        }

        // getter & setter methods

        public function getItemID () {
            return $this->itemID;
        }
        public function setItemID ($itemID) {
            $this->itemID = $itemID;
        }

        public function getCategoryID () {
            return $this->categoryID;
        }
        public function setCategory ($categoryID) {
            $this->categoryID = $categoryID;
        }

        public function getUnitofmeasurementID () {
            return $this->unitofmeasurementID;
        }
        public function setUnitofmeasurementID ($unitofmeasurementID) {
            $this->unitofmeasurementID = $unitofmeasurementID;
        }

        public function getItemdescription () {
            return $this->itemdescription;
        }
        public function setItemescription ($itemdescription) {
            $this->itemdescription = $itemdescription; 
        }

        public function getReorderlevel () {
            return $this->reorderlevel;
        }
        public function setReorderlevel ($reorderlevel) {
            $this->reorderlevel = $reorderlevel;
        }

        public function getItemname () {
            return $this->itemname;
        }
        public function setItemname ($itemname) {
            $this->itemname = $itemname;
        }

        public function getIsitemactive() {
            return $this->isitemactive;
        }
        public function setIsitemactive($isitemactive) {
            $this->isitemactive = $isitemactive;
        }

        public function getItemaverageprice () {
            return $this->itemaverageprice;
        }
        public function setItemaverageprice ($itemaverageprice) {
            $this->itemaverageprice = $itemaverageprice;
        }

        // here itemcode setter & getter

        // business logic methods

        public function isBelowReorderLevel () {
            $currentQuantity = StockBalanceClass::getQuantity($itemID);
            return $currentQuantity < $this->reorderlevel;
        }


        // here below CRUD classes

        public function saveItem () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "INSERT INTO tblitem (itemname, reorderlevel, itemdescription, unitid, categoryid, isitemactive) VALUES (?,?,?,?,?,?)";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare failed: ".$conn->error);
            }
            $isitemactiveInt = $this->isitemactive ? 1 : 0;
            $stmt->bind_param (
                "sisiii",
                $this->itemname,
                $this->reorderlevel,
                $this->itemdescription,
                $this->unitofmeasurementID,
                $this->categoryID,
                $isitemactiveInt
            );
            if ($stmt->execute()) {
                $this->itemID = $stmt->insert_id;
                echo "Item Saved Successfully with ID: ".$this->itemID;
            } else {
                echo "Item not saved Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function disableItem ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblitem SET isitemactive=0 WHERE itemid=?";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            
            return $success;
        }

        public static function updateItem ($itemID, $itemname, $reorderlevel, $itemdescription, $unitofmeasurementID, $categoryID, $itemaverageprice) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblitem SET itemname=?, reorderlevel=?, itemdescription=?, unitid=?, categoryid=?, isitemactive=?, itemaverageprice=? WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $isitemactive = 1;
            $stmt->bind_param(
                "sdsiiidi",
                $itemname,
                $reorderlevel,
                $itemdescription,
                $unitofmeasurementID,
                $categoryID,
                $isitemactive,
                $itemaverageprice,
                $itemID
            );
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
            return $success;
            
        }

        public static function updateItemAverageprice ($itemID, $averageprice) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblitem SET itemaverageprice=? WHERE itemid=?";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param("di", $averageprice, $itemID);
            $success = $stmt->execute();
            $stmt->close();
            $conn->close();
        }

        public function deleteItem () {
            $database = new DatabaseConnectionClass();
            $conn = $database->connectDB();
            if (empty($this->itemID)) {
                die("Error: Cannot delete item without an ID");
            }
            $sqlQuery = "DELETE FROM tblitem WHERE itemid=?";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $this->itemID);
            if ($stmt->execute()) {
                echo "Item Deleted Successfully";
            } else {
                echo "Error Deleting Item: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function fetchItemByID ($itemid) {
            $database = new DatabaseConnectionClass();
            $conn = $database->connectDB();
            $sqlQuery = "SELECT *FROM tblitem WHERE itemid=?";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemid);
            if (!$stmt->execute()) {
                die("Execute Failed: ".$stmt->error);
            }
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                $itemObj = new ItemClass();
                $itemObj->itemID = $row['itemid'];
                $itemObj->categoryID = $row['categoryid'];
                $itemObj->unitofmeasurementID = $row['unitid'];
                $itemObj->itemdescription = $row['itemdescription'];
                $itemObj->reorderlevel = $row['reorderlevel'];
                $itemObj->itemname = $row['itemname'];
                $stmt->close();
                $conn->close();
                return $itemObj;
            } else {
                $stmt->close();
                $conn->close();
                return null;
            }
        }

        public static function fetchAllItems () {
            $database = new DatabaseConnectionClass();
            $conn = $database->connectDB();
            $sqlQuery = "SELECT *FROM tblitem";
            $result = $conn->query($sqlQuery);
            if (!$result) {
                die("Query Failed: ".$conn->error);
            }
            $itemObjs = [];
            while ($row = $result->fetch_assoc()) {
                $itemObj = new ItemClass();
                $itemObj->itemID = $row['itemid'];
                $itemObj->categoryID = $row['categoryid'];
                $itemObj->unitofmeasurementID = $row['unitid'];
                $itemObj->itemdescription = $row['itemdescription'];
                $itemObj->reorderlevel = $row['reorderlevel'];
                $itemObj->itemname = $row['itemname'];
                $itemObjs[] = $itemObj;
            }
            $result->close();
            $conn->close();
            return $itemObjs;
        }

        public static function checkItemname($itemname) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT *FROM tblitem WHERE itemname=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("s",$itemname);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                echo "Item Name Already Exists!";
                return false;
            } else {
                echo "You have choosen unique itemname!";
                return true;
            }
        }

        public static function checkItemnameExist ($itemname) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT *FROM tblitem WHERE itemname=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("s",$itemname);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                //echo "Item Name exists & is Valid!";
                return true;
            } else {
                echo "Item Name doesnt exist!";
                return false;
            }
        }

        public static function fetchItemsTable($offset, $limit=5) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT itemid, itemname, reorderlevel, itemdescription, unitid, categoryid, isitemactive, itemaverageprice FROM tblitem WHERE isitemactive=1 LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $itemObjs = [];
            while ($row = $result->fetch_assoc()) {
                $itemObj = new ItemClass();
                $itemObj->itemID = $row['itemid'];
                $itemObj->itemname = $row['itemname'];
                $itemObj->reorderlevel = $row['reorderlevel'];
                $itemObj->itemdescription = $row['itemdescription'];
                $itemObj->unitofmeasurementID = $row['unitid'];
                $itemObj->categoryID = $row['categoryid'];
                $itemObj->isitemactive = $row['isitemactive'];
                $itemObj->itemaverageprice = $row['itemaverageprice'];
                $itemObjs[] = $itemObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $itemObjs;
        }

        public static function getTotalItems () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tblitem WHERE isitemactive=1;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        public static function fetchItemIDbyName ($itemname) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT itemid FROM tblitem WHERE itemname=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("s", $itemname);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                echo "Cannot find itemid with the itemname-".$itemname."<br>";
                return null;
            } else {
                //echo "Item Id fetched successfully!";
                $row = $result->fetch_assoc();
                return $row['itemid'];
            }
        }

        public static function fetchAvgpriceByID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT itemaverageprice FROM tblitem WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                echo "cannot fetch averageprice with the ID-".$itemID."<br>";
                return null;
            } else {
                $row = $result->fetch_assoc();
                return $row['itemaverageprice'];
            }
        }

        public static function fetchItemnameByID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT itemname FROM tblitem WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return null;
            } else {
                $row = $result->fetch_assoc();
                return $row['itemname'];
            }
        }

        public static function fetchUnitIDbyItemID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT unitid FROM tblitem WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return null;
            } else {
                $row = $result->fetch_assoc();
                return $row['unitid'];
            }
        }

        public static function getReorderlevelByItemID($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT reorderlevel FROM tblitem WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows == 0) {
                return null;
            } else {
                $row = $result->fetch_assoc();
                return $row['reorderlevel'];
            }
        }

    }
?>