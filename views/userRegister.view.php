<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="?">Home</a>
    <h1>Usuarios</h1>
    <form action="" method="POST">
        <label for="user_name">Nombre</label>
        <input type="text" id="user_name" name="user_name" placeholder="Nombre">
        <br>
        <label for="user_lastname">Apellido</label>
        <input type="text" id="user_lastname" name="user_lastname" placeholder="Apellido">
        <br>
        <label for="user_id">Identificacion</label>
        <input type="text" id="user_id" name="user_id" placeholder="Identificacion">
        <br>
        <label for="user_email">Email</label>
        <input type="email" id="user_email" name="user_email" placeholder="Email">
        <br>
        <label for="user_password">Contrasena</label>
        <input type="password" id="user_password" name="user_password" placeholder="Contrasena">
        <br>
        <label for="rol_code">Rol</label>
        <select id="rol_code" name="rol_code">
            
            <?php foreach ($roles as $rol) : ?>
            <option value="<?php echo $rol->getRolCode(); ?>">
                <?php echo $rol->getRolName(); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>