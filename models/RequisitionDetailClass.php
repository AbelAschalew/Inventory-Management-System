<?php
    class RequisitionDetailClass {
        private $requisitiondetailID;
        private $requisitionID;
        private $quantityrequested;
        private $itemID;

        public function getRequisitiondetilID () {
            return $this->requisitiondetailID;
        }
        public function setRequisitiondetailID ($requisitiondetailID) {
            $this->requisitiondetailID = $requisitiondetailID;
        }

        public function getRequisitionID () {
            return $this->requisitionID;
        }
        public function setRequisitionID ($requisitionID) {
            $this->requisitionID = $requisitionID;
        }

        public function getQuantityrequested () {
            return $this->quantityrequested;
        }
        public function setQuantityrequested ($quantityrequested) {
            $this->quantityrequested = $quantityrequested;
        }

        public function getItemID () {
            return $this->itemID;
        }
        public function setItemID ($itemID) {
            $this->itemID = $itemID;
        }

    }
?>