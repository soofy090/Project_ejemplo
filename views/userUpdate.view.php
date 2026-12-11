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
        <input type="hidden" id="user_code" name="user_code" value="<?php echo $user->getUserCode(); ?>">

        <label for="user_name">Nombre</label>
        <input type="text" id="user_name" name="user_name" value="<?php echo $user->getUserName(); ?>">
        <br>
        <label for="user_lastname">Apellido</label>
        <input type="text" id="user_lastname" name="user_lastname" value="<?php echo $user->getUserLastName(); ?>">
        <br>
        <label for="user_id">Identificacion</label>
        <input type="text" id="user_id" name="user_id" value="<?php echo $user->getUserId(); ?>">
        <br>
        <label for="user_email">Email</label>
        <input type="email" id="user_email" name="user_email" value="<?php echo $user->getUserEmail(); ?>">
        <br>
        <label for="user_password">Contrasena (dejar vacio para no cambiarla)</label>
        <input type="password" id="user_password" name="user_password">
        <br>
        <label for="rol_code">Rol</label>
        <select id="rol_code" name="rol_code">
            <?php foreach ($roles as $rol) : ?>
            <option value="<?php echo $rol->getRolCode(); ?>"
                <?php echo ($rol->getRolCode() == $user->getRolCode()) ? 'selected' : ''; ?>>
                <?php echo $rol->getRolName(); ?>
            </option>
            <?php endforeach; ?>
        </select>
        <br>
        <label for="user_state">Estado</label>
        <select id="user_state" name="user_state">
            <option value="1" <?php echo ($user->getUserState() == 1) ? 'selected' : ''; ?>>Activo</option>
            <option value="0" <?php echo ($user->getUserState() == 0) ? 'selected' : ''; ?>>Inactivo</option>
        </select>
        <br>
        <input type="submit" value="Enviar">
    </form>
</body>
</html>