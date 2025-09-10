<?php

    require_once '../config/DatabaseConnectionClass.php';

    class StockTransactionClass {
        private $transactionID;
        private $storeID;
        private $userID;
        private $transactiondatetime;
        private $quantity;
        private $transactiontype;
        private $remarks;
        private $itemID;
        private $reference;

        public function __construct ($storeID=null, $userID=null, $transactiontype=null, $quantity=null, $remarks=null, $itemID=null, $reference=null, $transactionID=null, $transactiondatetime=null) {
            $this->storeID = $storeID;
            $this->userID = $userID;
            $this->transactiontype = $transactiontype;
            $this->quantity = $quantity;
            $this->remarks = $remarks;
            $this->itemID = $itemID;
            $this->reference = $reference;
            $this->transactionID = $transactionID;
            $this->transactiondatetime = $transactiondatetime;
        }


        public function getStoreID () {
            return $this->storeID;
        }
        public function setStoreID ($storeID) {
            $this->storeID = $storeID;
        }

        public function getTransactionID () {
            return $this->transactionID;
        }
        public function setTransactionID ($transactionID) {
            $this->transactionID = $transactionID;
        }

        public function getUserID () {
            return $this->userID;
        }
        public function setUserID ($userID) {
            $this->userID = $userID;
        }

        public function getDatey () {
            return $this->datey;
        }
        public function setDatey ($datey) {
            $this->datey = $datey;
        }

        public function getTransactiondatetime () {
            return $this->transactiondatetime;
        }
        // public function setApprovetime ($approvetime) {
        //     $this->approvetime = $approvetime;
        // }

        public function getQuantity () {
            return $this->quantity;
        }
        public function setQuantity ($quantity) {
            $this->quantity = $quantity;
        }

        public function getTransactiontype () {
            return $this->transactiontype;
        }
        public function setTransactiontype ($transactiontype) {
            $this->transactiontype = $transactiontype;
        }

        public function getRemarks () {
            return $this->remarks;
        }
        public function setRemarks ($remarks) {
            $this->remarks = $remarks;
        }

        public function getItemID () {
            return $this->itemID;
        }
        public function setItemID ($itemID) {
            $this->itemID = $itemID;
        }

        public function getReference () {
            return $this->reference;
        }
        public function setReference ($reference) {
            $this->reference = $reference;
        }

        public function saveTransaction () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            $sqlQuery = "INSERT INTO tblstocktransaction (transactiontype, reference, remarks, quantity, userid, storeid, itemid) VALUES (?,?,?,?,?,?,?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare failed: ".$conn->error);
            }
            $stmt->bind_param (
                "sssdiii",
                $this->transactiontype,
                $this->reference,
                $this->remarks,
                $this->quantity,
                $this->userID,
                $this->storeID,
                $this->itemID
            );
            if ($stmt->execute()) {
                $this->transactionID = $stmt->insert_id;
                echo "Stockin Transaction Saved Successfully with ID: ".$this->transactionID;
            } else {
                echo "Transaction not saved Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function fetchTransactionsTable ($offset, $limit=5) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT transactionid, transactiontype, reference, remarks, quantity, transactiondate, userid, storeid, itemid FROM tblstocktransaction LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $transactionObjs = [];
            while ($row = $result->fetch_assoc()) {
                $transactionObj = new StockTransactionClass();
                $transactionObj->transactionID = $row['transactionid'];
                $transactionObj->transactiontype = $row['transactiontype'];
                $transactionObj->reference = $row['reference'];
                $transactionObj->remarks = $row['remarks'];
                $transactionObj->quantity = $row['quantity'];
                $transactionObj->transactiondatetime = $row['transactiondate'];
                $transactionObj->userID = $row['userid'];
                $transactionObj->storeID = $row['storeid'];
                $transactionObj->itemID = $row['itemid'];
                $transactionObjs[] = $transactionObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $transactionObjs;
        }

        public static function getTotalTransactions() {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tblstocktransaction;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        public static function getTotalQtySumByItemID ($itemID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT SUM(quantity) AS totalqtysum FROM tblstocktransaction WHERE itemid=?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param ("i", $itemID);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                return 0;
            } else {
                $row = $result->fetch_assoc();
                return $row['totalqtysum'];
            }
        }

    }
?>