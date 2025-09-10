<?php

    require_once '../config/DatabaseConnectionClass.php';

    class SystemLogClass {

        private $systemlogID;
        private $timedate;
        private $logaction;
        private $userID;

        public function __construct ($systemlogID=null, $timedate=null, $logaction=null, $userID=null) {
            $this->systemlogID = $systemlogID;
            $this->timedate = $timedate;
            $this->logaction = $logaction;
            $this->userID = $userID;
        }

        public function getSystemlogID () {
            return $this->systemlogID;
        }

        public function getTimedate () {
            return $this->timedate;
        }

        public function getLogaction () {
            return $this->logaction;
        }
        public function setLogaction ($logaction) {
            $this->logaction = $logaction;
        }

        public function getUserID () {
            return $this->userID;
        }
        public function setUserID ($userID) {
            $this->userID = $userID;
        }

        public static function storeLog($logaction, $userID) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "INSERT INTO tblsystemlog (logaction, userid) VALUES (?, ?);";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param ("si", $logaction, $userID);
            if ($stmt->execute()) {
                //echo "Systemlog Stored Successfully!!";
            } else {
                echo "Systemlog Not Stored Error: ".$stmt->error;
            }
            $stmt->close();
            $conn->close();
        }

        public static function fetchLogsTable ($offset, $limit=10) {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT systemlogid, timedate, logaction, userid FROM tblsystemlog LIMIT ?, ?;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->bind_param("ii",$offset,$limit);
            $stmt->execute();
            $result = $stmt->get_result();
            $logObjs = [];
            while ($row = $result->fetch_assoc()) {
                $logObj = new SystemLogClass();
                $logObj->systemlogID = $row['systemlogid'];
                $logObj->timedate = $row['timedate'];
                $logObj->logaction = $row['logaction'];
                $logObj->userID = $row['userid'];
                $logObjs[] = $logObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $logObjs;
        }

        public static function getTotalLogs () {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT COUNT(*) as total FROM tblsystemlog;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        public static function fetchRecentLogs() {
            $database = new DatabaseConnectionClass();
            $conn = $database->conn;
            if (!$conn) {
                die("connection failed!!");
            }
            $sqlQuery = "SELECT systemlogid, timedate, logaction, userid FROM tblsystemlog ORDER BY timedate DESC LIMIT 5;";
            $stmt = $conn->prepare($sqlQuery);
            if (!$stmt) {
                die("Prepare Failed: ".$conn->error);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows < 1) {
                return null;
            }
            $logObjs = [];
            while ($row = $result->fetch_assoc()) {
                $logObj = new SystemLogClass();
                $logObj->systemlogID = $row['systemlogid'];
                $logObj->timedate = $row['timedate'];
                $logObj->logaction = $row['logaction'];
                $logObj->userID = $row['userid'];
                $logObjs[] = $logObj;
            }
            $result->close();
            $stmt->close();
            $conn->close();
            return $logObjs;
        }

    }
?>