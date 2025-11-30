<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../estilos/estilosnav.css">
    <link rel="stylesheet" href="../estilos/estiloscargar.css">
</head>
<body>
    <?php 
        require_once 'nav.php'; 
    ?>
    <div>
        <h1>Lista de Usuarios</h1>
        <hr>
        <a href="index.php?accion=guardarusuario" class="create-new-button">Crear Nuevo</a>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>Clave</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Fecha Registro</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($usuarios)){
                ?>
                    <?php
                        foreach($usuarios as $usu){
                    ?>
                    <tr>
                        <td><?=$usu->getIdusuario()?></td>
                        <td><?=$usu->getNombre()?></td>
                        <td><?=$usu->getApellido()?></td>
                        <td><?=$usu->getCorreo()?></td>
                        <td><?=$usu->getClave()?></td>
                        <td><?=$usu->getRol()?></td>
                        <td><?=$usu->getEstado()?></td>
                        <td><?=$usu->getFecharegistro()?></td>

                        <td><a href="index.php?accion=modificarusuario&idusu=<?=$usu->getIdusuario()?>">Modificar</a></td>
                        <td><a href="index.php?accion=borrarusuario&idusu=<?=$usu->getIdusuario()?>">Borrar</a></td>
                    </tr>
                    <?php
                        }
                    ?>
                <?php
                    }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>