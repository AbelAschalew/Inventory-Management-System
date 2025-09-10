<?php
    class StoreAssignmentClass {
        private $assignmentID;
        private $status;
        private $storeID;
        private $userID;
        private $assignmentdate;

        public function getAssignmentID () {
            return $this->assignmentID;
        }
        public function setAssignmentID ($assignmentID) {
            $this->assignmentID = $assignmentID;
        }

        public function getStatus () {
            return $this->status;
        }
        public function setStatus ($status) {
            $this->status = $status;
        }

        public function getStoreID () {
            return $this->storeID;
        }
        public function setStoreID ($storeID) {
            $this->storeID = $storeID;
        }

        public function getUserID () {
            return $this->userID;
        }
        public function setUserID ($userID) {
            $this->userID = $userID;
        }

        public function getAssignmentdate () {
            return $this->assignmentdate;
        }
        public function setAssignmentdate ($assignmentdate) {
            $this->assignmentdate = $assignmentdate;
        }

    }
?>