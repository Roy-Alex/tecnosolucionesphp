<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../estilos/estilosguardarMo.css">
</head>
<body>
    <div class="form-container">
        <h1>Actualizar Proyecto</h1>
        <hr>
        <form action="index.php?accion=modificarproyecto" method="post">
            <input type="hidden" name="txtId" value="<?= isset($proyecto) ? $proyecto->getIdproyecto() : '' ?>">
            <label>Cliente:</label><br>
            <select name="txtIdcli">
                <option value="">Seleccione Cliente</option>
                <?php
                    require_once '../config/DB.php';
                    $db=DB::conectar();
                    $sql="select * from clientes";
                    $ps=$db->prepare($sql);
                    $ps->execute();
                    $filas = $ps->fetchAll();
                    foreach($filas as $f){
                ?>
                <option value="<?=$f[0]?>" <?= (isset($proyecto) && $proyecto->getIdcliente() == $f[0]) ? 'selected' : '' ?>><?=$f[1]?></option>
                <?php
                    }
                ?>
            </select>
            <br>
            <label>Nombre:</label><br>
            <input type="text" name="txtNom" placeHolder="Nombre" value="<?= isset($proyecto) ? $proyecto->getNombre() : '' ?>"><br>
            <label>Descripción:</label><br>
            <input type="text" name="txtDes" placeHolder="Descripción" value="<?= isset($proyecto) ? $proyecto->getDescripcion() : '' ?>"><br>
            <label>Fecha de Inicio:</label><br>
            <input type="date" name="fechai" value="<?=isset($proyecto) ? $proyecto->getFechainicio() : ''?>"><br>
            <label>Fecha Final:</label><br>
            <input type="date" name="fechaf" value="<?=isset($proyecto) ? $proyecto->getFechafin() : ''?>"><br>
            <label>Estado:</label><br>
            <select name="cbxEst" >
                <option value="">Estado</option>
                <option value="pendiente" <?= (isset($proyecto) && $proyecto->getEstado() == 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                <option value="progreso" <?= (isset($proyecto) && $proyecto->getEstado() == 'progreso') ? 'selected' : '' ?>>Progreso</option>
                <option value="finalizado" <?= (isset($proyecto) && $proyecto->getEstado() == 'finalizado') ? 'selected' : '' ?>>Finalizado</option>
            </select><br>
            <label>Presupuesto:</label><br>
            <input type="number" name="precio" placeHolder="Presupuesto" value="<?= isset($proyecto) ? $proyecto->getPresupuesto() : '' ?>"><br>
            <label>Usuario:</label><br>
            <select name="txtIdusu">
                <option value="">Seleccione Usuario</option>
                <?php
                    $db=DB::conectar();
                    $sql="select * from usuarios";
                    $ps=$db->prepare($sql);
                    $ps->execute();
                    $filas = $ps->fetchAll();
                    foreach($filas as $f){
                ?>
                <option value="<?=$f[0]?>" <?= (isset($proyecto) && $proyecto->getIdusuario() == $f[0]) ? 'selected' : '' ?>><?=$f[1]?></option>
                <?php
                    }
                ?>
            </select>
            <br>
            <div class="button-group">
                <button type="submit" class="btn-submit btn-primary">Actualizar</button>
                <a href="index.php?accion=cargarproyectos" class="btn-submit btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>