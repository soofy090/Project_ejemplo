<?php
require_once "models/User.php";
require_once "models/Rol.php";
class Users{
    public function main(){
        echo "Estoy en el controlador de Usuarios";
    }

    // Ejemplo del profesor: Registrar un Rol desde User
    public function Register(){
        //Objeto1: Setters y Getters
        $user1 = new User;
        $user1->setRolCode(45);
        $user1->setRolName("cajero");
        $user1->create_rol();
    }

    //C: (Create). Registrar Usuario
    public function userRegister(){
        if($_SERVER['REQUEST_METHOD'] == 'GET'){
            $roles = new Rol;
            $roles = $roles->read_roles();
            require_once "views/userRegister.view.php";
        }
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($_POST['rol_code'] === ''){
              die("Debe seleccionar un rol");
            }
            $rolCode = $_POST['rol_code'];
            // Orden: rolCode, userCode, userName, userLastname, userId, userEmail, userPassword, userState
            $user = new User(
                $rolCode,
                null,
                $_POST['user_name'],
                $_POST['user_lastname'],
                $_POST['user_id'],
                $_POST['user_email'],
                sha1($_POST['user_password']),
                1
            );
            $user->create_user();
            header("Location: ?c=Users&a=getAllUsers");
        }
    }

    // R: (Read). Consultar Usuarios
    public function getAllUsers(){
        $users = new User;
        $users = $users->read_users();
        require_once "views/getAllUsers.view.php";
    }

    // R: (Read). Consultar Un Usuario
    public function getUserById(){
        if (!isset($_GET['idUser'])) {
            header("Location: ?c=Users&a=getAllUsers");
            exit;
        }
        $user = new User();
        $user = $user->getuser_bycode($_GET['idUser']);
        require_once "views/getUserById.view.php";
    }

    // U: (Update). Actualizar Usuario
    public function userUpdate(){
        //Obtener el Usuario por Id
        if ($_SERVER['REQUEST_METHOD'] == 'GET'){
            if (!isset($_GET['idUser'])) {
                header("Location: ?c=Users&a=getAllUsers");
                exit;
            }
            $user = new User();
            $user = $user->getuser_bycode($_GET['idUser']);
            $roles = new Rol;
            $roles = $roles->read_roles();
            require_once "views/userUpdate.view.php";
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            //Actualizar el usuario
            $rolCode = ($_POST['rol_code'] === '') ? null : $_POST['rol_code'];
            $userUpdate = new User;
            $userUpdate->setUserCode($_POST['user_code']);
            $userUpdate->setRolCode($rolCode);
            $userUpdate->setUserName($_POST['user_name']);
            $userUpdate->setUserLastName($_POST['user_lastname']);
            $userUpdate->setUserId($_POST['user_id']);
            $userUpdate->setUserEmail($_POST['user_email']);
            $userUpdate->setUserState($_POST['user_state']);
            if ($_POST['user_password'] !== '') {
                $userUpdate->setUserPassword(sha1($_POST['user_password']));
            }
            $userUpdate->update_user();
            header("Location: ?c=Users&a=getAllUsers");
        }
    }

    // D: (Delete). Eliminar Usuario
    public function userDelete(){
        if (!isset($_GET['idUser'])) {
            header("Location: ?c=Users&a=getAllUsers");
            exit;
        }
        $user = new User;
        $user->delete_user($_GET['idUser']);
        header("Location: ?c=Users&a=getAllUsers");
    }
}
?>