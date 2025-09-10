<?php
    class RequisitionClass {
        private $requisitionID;
        private $storeID;
        private $requestdate;
        private $requestedbyuserID;
        private $approvetime;
        private $createdbyuser; // this is a userID
        private $createdattime;
        private $status;
        private $approvedbyuser;

        // here constructor

        public function _construct ($requisitionID, $storeID, $requestdate, $requestedbyuserID, $approvetime, $createdbyuser, $createdattime, $status, $approvedbyuser) {
            $this->requisitionID = $requisitionID;
            $this->storeID = $storeID;
            $this->requestdate = $requestdate;
            $this->requestedbyuserID = $requestedbyuserID;
            $this->approvetime = $approvetime;
            $this->createdbyuser = $createdbyuser;
            $this->createdattiem = $createdattime;
            $this->status = $status;
            $this->approvedbyuser = $approvedbyuser;
        }

        // below is setter & getter methods

        public function getRequisitionID () {
            return $this->requisitionID;
        }
        public function setRequisitionID ($requisitionID) {
            $this->requisitionID = $requisitionID;
        }

        public function getStoreID () {
            return $this->storeID;
        }
        public function setStoreID ($storeID) {
            $this->storeID = $storeID;
        }

        public function getRequestdate () {
            return $this->requestdate;
        }
        public function setRequestdate ($requestdate) {
            $this->requestdate = $requestdate;
        }

        public function getRequestedbyuserID () {
            return $this->requestedbyuserID;
        }
        public function setRequestedbyuserID ($requestedbyuserID) {
            $this->requestedbyuserID = $requestedbyuserID;
        }

        public function getApprovetime () {
            return $this->approvetime;
        }
        public function setApprovetime ($approvetime) {
            $this->approvetime = $approvetime;
        }

        public function getCreatedbyuser () {
            return $this->createdbyuser;
        }
        public function setCreatedbyuser ($createdbyuser) {
            $this->createdbyuser = $createdbyuser;
        }

        public function getCreatedattime () {
            return $item->createdattime;
        }
        public function setCreatedattime ($createdattime) {
            $this->createdattime = $createdattime;
        }

        public function getStatus () {
            return $item->status;
        }
        public function setStatus ($status) {
            $this->status = $status;
        }

        public function getApprovedbyuser () {
            return $this->approvedbyuser;
        }
        public function setApprovedbyuser ($approvedbyuser) {
            $this->approvedbyuser = $approvedbyuser;
        }


    }
?>