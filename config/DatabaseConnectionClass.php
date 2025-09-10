<?php
    class DatabaseConnectionClass {
        private $dbhost = "localhost";
        private $dbusername = "root";
        private $dbpassword = "";
        private $databasename = "inventorymanagementdb";

        public $conn;

        public function __construct () {
            $this->connectDB();
        }

        public function connectDB () {
            // the below code enables MySqli exceptions for errors
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            try {
                $this->conn = new mysqli (
                    $this->dbhost,
                    $this->dbusername,
                    $this->dbpassword,
                    $this->databasename
                );
                $this->conn->set_charset("utf8mb4");


            } catch (mysqli_sql_exception $e) {
                echo "database connection failed!!";
                die("Database Connection Failed: ".$e->getMessage());
            }
        }

        public function closeConnection () {
            if ($this->conn) {
                $this->conn->close();
            }
        }

    }
    
?>