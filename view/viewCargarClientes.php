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
        <h1>Lista de Clientes</h1>
        <hr>
        <a href="index.php?accion=guardarcliente" class="create-new-button">Crear Nuevo</a>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Dni</th>
                    <th>Telefono</th>
                    <th>Correo</th>
                    <th>Dirección</th>
                    <th>Fecha Registro</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($clientes)){
                ?>
                    <?php
                        foreach($clientes as $cli){
                    ?>
                    <tr>
                        <td><?=$cli->getIdcliente()?></td>
                        <td><?=$cli->getNombre()?></td>
                        <td><?=$cli->getApellido()?></td>
                        <td><?=$cli->getDni()?></td>
                        <td><?=$cli->getTelefono()?></td>
                        <td><?=$cli->getCorreo()?></td>
                        <td><?=$cli->getDireccion()?></td>
                        <td><?=$cli->getFecharegistro()?></td>

                        <td><a href="index.php?accion=modificarcliente&idcli=<?=$cli->getIdcliente()?>">Modificar</a></td>
                        <td><a href="index.php?accion=borrarcliente&idcli=<?=$cli->getIdcliente()?>">Borrar</a></td>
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