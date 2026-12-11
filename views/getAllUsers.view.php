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
    <table border="1">
        <thead>
            <th>Codigo</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Identificacion</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            <?php foreach ($users as $user) : ?>
            <tr>
                <td><?php echo $user->getUserCode(); ?></td>
                <td><?php echo $user->getUserName(); ?></td>
                <td><?php echo $user->getUserLastName(); ?></td>
                <td><?php echo $user->getUserId(); ?></td>
                <td><?php echo $user->getUserEmail(); ?></td>
                <td><?php echo $user->getRolName(); ?></td>
                <td><?php echo $user->getUserState() == 1 ? 'Activo' : 'Inactivo'; ?></td>
                <td>
                    <a href="?c=Users&a=getUserById&idUser=<?php echo $user->getUserCode(); ?>">Consultar</a>
                    <a href="?c=Users&a=userUpdate&idUser=<?php echo $user->getUserCode(); ?>">Actualizar</a>
                    <a href="?c=Users&a=userDelete&idUser=<?php echo $user->getUserCode(); ?>">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>