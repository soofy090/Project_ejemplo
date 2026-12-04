<?php
  class Users{
    public function main(){}
    public function register(){
        require_once "models/User.php";
        //Instancia la Clase
        $user = new User;
        $user2 = new User;

        //Pasar los datos
        $user->setRolCode(1);
        $user->setUserCode(1);
        $user->setUserName("Naomy");

        //Instanciar Clase y Pasar datos a partir del Constructor
        $user2 = new User(2, 2, "Pepito", "Perez", "123456", "pep1toperez@.com", "12345", 0); 

        //Retornar Datos del Primer Objeto
        echo "<br>" . "Codigo Rol: " . $user->getRolCode();
        echo "<br>" . "Codigo Usuario: " . $user->getUserCode();
        echo "<br>" . "Nombre Usuario: " . $user->getUserName();

        //Retornar Datos del Segundo Objeto
         echo "<br>" . "Codigo Rol: " . $user2->getRolCode();
        echo "<br>" . "Codigo Usuario: " . $user2->getUserCode();
        echo "<br>" . "Nombre Usuario: " . $user2->getUserName();

    }
  } 
?>