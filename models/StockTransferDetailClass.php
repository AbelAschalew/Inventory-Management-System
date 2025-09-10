<?php
    class StockTransferDetailClass {
        private $transferdetailID;
        private $transferID;
        private $quantity;
        private $itemID;

        public function getTransferdetailID () {
            return $this->transferdetailID;
        }
        public function setTransferdetailID ($transferdetailID) {
            $this->transferdetailID = $transferdetailID;
        }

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

        public function getItemID () {
            return $this->itemID;
        }
        public function setItemID ($itemID) {
            $this->itemID = $itemID;
        }

    }
?>