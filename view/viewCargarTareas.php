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
        <h1>Lista de Tareas</h1>
        <hr>
        <a href="index.php?accion=guardartarea" class="create-new-button">Crear Nuevo</a>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Id Proyecto</th>
                    <th>Titulo</th>
                    <th>Descripción</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Estado</th>
                    <th>Id Usuario</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($tareas)){
                ?>
                    <?php
                        foreach($tareas as $tar){
                    ?>
                    <tr>
                        <td><?=$tar->getIdtarea()?></td>
                        <td><?=$tar->getIdproyecto()?></td>
                        <td><?=$tar->getTitulo()?></td>
                        <td><?=$tar->getDescripcion()?></td>
                        <td><?=$tar->getFechainicio()?></td>
                        <td><?=$tar->getFechafin()?></td>
                        <td><?=$tar->getEstado()?></td>
                        <td><?=$tar->getIdusuario()?></td>

                        <td><a href="index.php?accion=modificartarea&idtar=<?=$tar->getIdtarea()?>">Modificar </a></td>
                        <td><a href="index.php?accion=borrartarea&idtar=<?=$tar->getIdtarea()?>">Borrar</a></td>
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