<?php

    require_once '../config/DatabaseConnectionClass.php';
    //include 'ItemClass.php';


    class StockBalanceClass {
        private $balanceID;
        private $itemID;
        private $storeID;
        private $quantity;
        private $lastupdated;
        private $itemtotalprice;

        public function __construct ($itemID=null, $storeID=null, $quantity=null, $itemtotalprice=null) {
            $this->itemID = $itemID;
            $this->storeID = $storeID;
            $this->quantity = $quantity;
            $this->itemtotalprice = $itemtotalprice;
        }

        public function getBalanceID () {
            return $this->balanceID;
        }
        public function setBalanceID ($balanceID) {
            $this->balanceID = $balanceID;
        }

        public function getItemID () {
            return $this->itemID;
        }
        public function setItemID ($itemID) {
            $this->itemID = $itemID;
        }

        public function getStoreID () {
            return $this->storeID;
        }
        public function setStoreID ($storeID) {
            $this->storeID = $storeID;
        }

        public function getQuantity () {
            return $this->quantity;
        }
        public function setQuantity ($quantity) {
            $this->quantity = $quantity;
        }

        // here setter & getter for lastupdated if relevant
        public function getLastupdated () {
            return $this->lastupdated;
        }
        public function setLastupdated ($lastupdated) {
            $this->lastupdated = $lastupdated;
        }

        public function getItemtotalprice () {
            return $this->itemtotalprice;
        }
        public function setItemtotalprice ($itemtotalprice) {
            $this->itemtotalprice = $itemtotalprice;
        }

        // Below CRUD methods

        public function saveStockbalance () {
            $itemid = $this->itemID;
            $itemaverageprice = ItemClass::fetchAvgpriceByID($itemid);
            $this->itemtotalprice = $itemaverageprice * $this->quantity;
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "INSERT INTO tblstockbalnce (quantity, itemid, storeid, itemtotalprice) VALUES (?, ?, ?, ?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare failed: ".$conn->error);
            }
            $stmt->bind_param (
                "diid",
                $this->quantity,
                $this->itemID,
                $this->storeID,
                $this->itemtotalprice
            );
            if ($stmt->execute()) {
                $this->balanceID = $stmt->insert_id;
                echo "Balance Saved Successfully with ID: ".$this->itemID;
            } else {
                echo "Balance not saved Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function updateBalance ($balanceID, $totalquantity, $totalprice) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "UPDATE tblstockbalnce SET quantity=?, itemtotalprice=? WHERE balanceid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Error Prepare Failed ".$conn->error);
            }
            $stmt->bind_param (
                "ddi",
                $totalquantity,
                $totalprice,
                $balanceID
            );
            if (!$stmt->execute()) {
                echo "Balance Update Failed!!";
            } else {
                echo "Balance Update Successfull!";
            }
        }

        public static function fetchQuantityByID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT quantity FROM tblstockbalnce WHERE itemid=?;";
             $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                return 0;
            } else {
                $row = $result->fetch_assoc();
                return $row['quantity'];
            }
        }

        public static function checkRecordExistByItemID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT * FROM tblstockbalnce WHERE itemid=?;";
             $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                echo "Cannot find itemquantity record in StockBalance table!";
                return false;
            } else {
                echo "Itemquantity record found in StockBalance table!";
                return true;
            }
        }

        public static function fetchBalanceIDbyItemID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT balanceid FROM tblstockbalnce WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                echo "cannot find balanceid with itemid-".$itemID."<br>";
                return null;
            } else {
                $row = $result->fetch_assoc();
                $balanceid = $row['balanceid'];
                return $balanceid;
            }
        }

        public static function fetchStoreIDbyItemID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT storeid FROM tblstockbalnce WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                //echo "cannot find balanceid with itemid-".$itemID."<br>";
                return 0;
            } else {
                $row = $result->fetch_assoc();
                $balanceid = $row['storeid'];
                return $balanceid;
            }
        }

        public static function fetchTotalpriceByBalanceID ($balanceID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT itemtotalprice FROM tblstockbalnce WHERE balanceid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param ("i", $balanceID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                echo "cannot find itemtotalprice with balanceid-".$balanceID."<br>";
                return null;
            } else {
                $row = $result->fetch_assoc();
                $itemtotalprice = $row['itemtotalprice'];
                return $itemtotalprice;
            }
        }

        public static function fetchTotalpriceByItemID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT itemtotalprice FROM tblstockbalnce WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param ("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                //echo "cannot find itemtotalprice with balanceid-".$itemID."<br>";
                return 0;
            } else {
                $row = $result->fetch_assoc();
                $itemtotalprice = $row['itemtotalprice'];
                return $itemtotalprice;
            }
        }

        public static function getTotalItemsQuantity () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT SUM(quantity) AS TotalItemsQuantity FROM tblstockbalnce;";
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
                if ($row['TotalItemsQuantity'] == null) {
                    return 0;
                }
                return $row['TotalItemsQuantity'];
            }
        }

        public static function getTotalItemsPrice () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT SUM(itemtotalprice) AS TotalItemsPrice FROM tblstockbalnce;";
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
                if ($row['TotalItemsPrice'] == null) {
                    return 0;
                }
                return $row['TotalItemsPrice'];
            }
        }

    }
?>