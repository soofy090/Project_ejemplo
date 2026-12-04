<?php
    class User{
                    //   1ra Parte: Atributos
        private $rolCode;
        private $userCode;
        private $userName;
        private $userLastname;
        private $userId;
        private $userEmail;
        private $userPassword;
        private $userState;

                    // 2da Parte: Metodos
        //2.1. Constructores
         public function _construct($rolCode,$userCode,$userName,$userLastname,$userId,$userEmail,$userPassword,$userState){
                $this->RolCode = $RolCode;
                $this->userCode = $userCode;
                $this->userName = $userName;
                $this->userLastname = $userLastname;
                $this->userId = $userId;
                $this->userEmail = $userEmail;
                $this->userPassword = $userPassword;
                $this->userState = $userState; 
         }
        //2.2. Setter y Getters
        #Codigo Rol
        public function setRolCode($rolCode){
            $this->rolCode = $rolCode;
        }
        public function getRolCode(){
            return $this->rolCode;
        }
        # Codigo del Usuario
        public function setUserCode($userCode){
            $this->userCode = $userCode;
        }
        public function getUserCode(){
            return $this->userCode;
        }
        #Nombre del Usuario
        public function setUserName($userName){
            $this ->userName = $userName;
        }
        public function getUserName(){
            return $this->userName;
        }
    }
?>