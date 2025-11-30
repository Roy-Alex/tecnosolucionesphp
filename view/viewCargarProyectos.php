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
        <h1>Lista de Proyectos</h1>
        <hr>
        <a href="index.php?accion=guardarproyecto" class="create-new-button">Crear Nuevo</a>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Id Cliente</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Estado</th>
                    <th>Presupuesto</th>
                    <th>Id Usuario</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($proyectos)){
                ?>
                    <?php
                        foreach($proyectos as $pro){
                    ?>
                    <tr>
                        <td><?=$pro->getIdproyecto()?></td>
                        <td><?=$pro->getIdcliente()?></td>
                        <td><?=$pro->getNombre()?></td>
                        <td><?=$pro->getDescripcion()?></td>
                        <td><?=$pro->getFechainicio()?></td>
                        <td><?=$pro->getFechafin()?></td>
                        <td><?=$pro->getEstado()?></td>
                        <td><?=$pro->getPresupuesto()?></td>
                        <td><?=$pro->getIdusuario()?></td>

                        <td><a href="index.php?accion=modificarproyecto&idpro=<?=$pro->getIdproyecto()?>">Modificar</a></td>
                        <td><a href="index.php?accion=borrarproyecto&idpro=<?=$pro->getIdproyecto()?>">Borrar</a></td>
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