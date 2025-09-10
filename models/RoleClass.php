<?php
    class RoleClass {
        private $roleID;
        private $rolename;
        private $description;

        public function getRoleID () {
            return $this->roleID;
        }
        public function setRoleID ($roleID) {
            $this->roleID = $roleID;
        }

        public function getRolename () {
            return $this->rolename;
        }
        public function setRolename ($rolename) {
            $this->rolename = $rolename;
        }

        public function getDescription () {
            return $this->description;
        }
        public function setDescription ($description) {
            $this->description = $description;
        }

    }
?>