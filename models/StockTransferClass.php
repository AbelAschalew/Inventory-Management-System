<?php
    class StockTransferClass {
        private $transferID;
        private $quantity;
        private $transferdate;
        //private $approvedbyuser;
        //private $approvetime;
        private $createdbyuser;
        private $createdattime;
        private $tostoreID;
        private $fromstoreID;
        //private $userID;

        public function getTransferID () {
            return $this->transferID;
        }
        public function setTransferID ($transferID) {
            $this->transferID = $transferID;
        }

        public function getQuantity () {
            return $this->quantity;
        }
        public function setQuantity ($quantity) {
            $this->quantity = $quantity;
        }

        public function getTransferdate () {
            return $this->transferdate;
        }
        public function  setTransferdate ($transferdate) {
            $this->transferdate = $transferdate;
        }

        public function getCreatedbyuser () {
            return $this->createdbyuser;
        }
        public function setCreatedbyuser ($createdbyuser) {
            $this->createdbyuser = $createdbyuser;
        }

        public function getCreatedattime () {
            return $this->createdattime;
        }
        public function setCreatedattime ($createdattime) {
            $this->createdattime = $createdattime;
        }

        public function getTostoreID () {
            return $this->tostoreID;
        }
        public function setTostoreID ($tostoreID) {
            $this->tostoreID = $tostoreID;
        }

        public function getFromstoreID () {
            return $this->fromstoreID;
        }

    }
?>