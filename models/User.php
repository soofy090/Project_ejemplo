<?php
require_once "models/DataBase.php";
    
class User{
                    //   1ra Parte: Atributos
        private $rol_code;
        private $user_code;
        private $user_name;
        private $user_lastname;
        private $user_id;
        private $user_email;
        private $user_password;
        private $user_state;
        private $rol_name;
        private $dbh;

                    // 2da Parte: Sobrecarga Constructores
        //2.1. Constructores
        public function __construct(){
            $this->dbh = DataBase::connection();
            $a = func_get_args();
            $i = func_num_args();
            if (method_exists($this, $f = '__construct' . $i)){
                call_user_func_array(array($this, $f), $a);
            }
        } 
    
        // Constructor Sin parametros: Vacio
        public function __construct0(){}

        

        //Constructor con 8 parametros:
              
        public function __construct8($rol_code, $user_code, $user_name, $user_lastname, $user_id, $user_email, $user_password, $user_state){
                       $this->rol_code      = $rol_code;
                       $this->user_code     = $user_code;
                       $this->user_name     = $user_name;
                       $this->user_lastname = $user_lastname;
                       $this->user_id       = $user_id;
                       $this->user_email    = $user_email;
                      $this->user_password = $user_password;
                      $this->user_state    = $user_state;
        }
         
        //2.2. Setter y Getters
        #Codigo Rol
        public function setRolCode($rol_code){
            $this->rol_code = $rol_code;
        }
        public function getRolCode(){
            return $this->rol_code;
        }
        # Codigo del Usuario
        public function setUserCode($user_code){
            $this->user_code = $user_code;
        }
        public function getUserCode(){
            return $this->user_code;
        }
        #Nombre del Usuario
        public function setUserName($user_name){
            $this ->user_name = $user_name;
        }
        public function getUserName(){
            return $this->user_name;
        }
        #Apellido del Usuario
         public function setUserLastName($user_lastname){
            $this ->user_lastname = $user_lastname;
        }
        public function getUserLastName(){
            return $this->user_lastname;
        }
        #Identificacion del Usuario
         public function setUserId($user_id){
            $this ->user_id = $user_id;
        }
        public function getUserId(){
            return $this->user_id;
        }

        #Email del Usuario
        public function setUserEmail($user_email){
            $this->user_email = $user_email;
        }
        public function getUserEmail(){
            return $this->user_email;
        }
        #Contrasena del Usuario
        public function setUserPassword($user_password){
            $this->user_password = $user_password;
        }
        public function getUserPassword(){
            return $this->user_password;
        }
        #Nombre del Rol
        public function setRolName($rol_name){
            $this->rol_name = $rol_name;
        }
        public function getRolName(){
            return $this->rol_name;
        }
        
        #Estado del Usuario  <-- este es el que causa el Fatal error
public function setUserState($user_state){
    $this->user_state = $user_state;
}
public function getUserState(){
    return $this->user_state;
}

        //Persistencia a la Base de Datos

        #RF03_CU03 - Registrar Rol
        public function create_rol(){
            try {
              $sql = 'INSERT INTO ROLES VALUES (:rolCode,:rolName)';
                $stmt = $this->dbh->prepare($sql);
                $stmt->bindValue('rolCode', $this->getRolCode());
                 $stmt->bindValue('rolName', $this->getRolName());
                 $stmt->execute();
            } catch (Exception $e) {
                die($e->getMessage());
            }
        }

        // C: (Create). Registrar Usuario
    public function create_user(){
        try {
            $code = $this->getUserCode();
            if ($code === null) {
                $code = $this->dbh->query('SELECT COALESCE(MAX(user_code), 0) + 1 FROM USERS')->fetchColumn();
            }
            $sql = 'INSERT INTO USERS (rol_code, user_code, user_name, user_lastname, user_id, user_email, user_password, user_state)
                    VALUES (:rolCode, :userCode, :userName, :userLastname, :userId, :userEmail, :userPassword, :userState)';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('rolCode', $this->getRolCode());
            $stmt->bindValue('userCode', $code);
            $stmt->bindValue('userName', $this->getUserName());
            $stmt->bindValue('userLastname', $this->getUserLastName());
            $stmt->bindValue('userId', $this->getUserId());
            $stmt->bindValue('userEmail', $this->getUserEmail());
            $stmt->bindValue('userPassword', $this->getUserPassword());
            $stmt->bindValue('userState', $this->getUserState());
            $stmt->execute();
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

     // R: (Read). Consultar Usuarios
    public function read_users(){
        try {
            $users = [];
            $sql = 'SELECT u.rol_code, u.user_code, u.user_name, u.user_lastname, u.user_id,
                           u.user_email, u.user_state, r.rol_name
                    FROM USERS AS u
                    LEFT JOIN ROLES AS r ON u.rol_code = r.rol_code';
            $stmt = $this->dbh->query($sql);
            foreach ($stmt->fetchAll() as $userDb) {
                $user = new User;
                $user->setRolCode($userDb['rol_code']);
                $user->setUserCode($userDb['user_code']);
                $user->setUserName($userDb['user_name']);
                $user->setUserLastName($userDb['user_lastname']);
                $user->setUserId($userDb['user_id']);
                $user->setUserEmail($userDb['user_email']);
                $user->setUserState($userDb['user_state']);
                $user->setRolName($userDb['rol_name']);
                array_push($users, $user);
            }
            return $users;
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    // R: (Read). Consultar un Usuario
    public function getuser_bycode($userCode){
        try {
            $sql = 'SELECT u.rol_code, u.user_code, u.user_name, u.user_lastname, u.user_id,
                           u.user_email, u.user_state, r.rol_name
                    FROM USERS AS u
                    LEFT JOIN ROLES AS r ON u.rol_code = r.rol_code
                    WHERE u.user_code=:userCode';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('userCode', $userCode);
            $stmt->execute();
            $userDb = $stmt->fetch();
            $user = new User;
            $user->setRolCode($userDb['rol_code']);
            $user->setUserCode($userDb['user_code']);
            $user->setUserName($userDb['user_name']);
            $user->setUserLastName($userDb['user_lastname']);
            $user->setUserId($userDb['user_id']);
            $user->setUserEmail($userDb['user_email']);
            $user->setUserState($userDb['user_state']);
            $user->setRolName($userDb['rol_name']);
            return $user;
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    // U: (Update). Actualizar Usuario
    public function update_user(){
        try {
            $sql = 'UPDATE USERS SET
                        rol_code = :rolCode,
                        user_name = :userName,
                        user_lastname = :userLastname,
                        user_id = :userId,
                        user_email = :userEmail,
                        user_state = :userState';
            // La contrasena solo se cambia si se escribio una nueva
            $changePassword = ($this->getUserPassword() !== null && $this->getUserPassword() !== '');
            if ($changePassword) {
                $sql .= ', user_password = :userPassword';
            }
            $sql .= ' WHERE user_code = :userCode';

            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('rolCode', $this->getRolCode());
            $stmt->bindValue('userName', $this->getUserName());
            $stmt->bindValue('userLastname', $this->getUserLastName());
            $stmt->bindValue('userId', $this->getUserId());
            $stmt->bindValue('userEmail', $this->getUserEmail());
            $stmt->bindValue('userState', $this->getUserState());
            if ($changePassword) {
                $stmt->bindValue('userPassword', $this->getUserPassword());
            }
            $stmt->bindValue('userCode', $this->getUserCode());
            $stmt->execute();
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    // D: (Delete). Eliminar Usuario
    public function delete_user($userCode){
        try {
            $sql = 'DELETE FROM USERS WHERE user_code = :userCode';
            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue('userCode', $userCode);
            $stmt->execute();
        } catch (Exception $e) {
            die($e->getMessage());
        }
    }

    }
?>