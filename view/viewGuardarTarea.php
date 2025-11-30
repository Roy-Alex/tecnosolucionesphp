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
        <h1>Inserción de Tarea</h1>
        <hr>
        <form action="index.php?accion=guardartarea" method="post">
            <label>Proyecto:</label><br>
            <select name="txtIdpro">
                <option value="">Seleccione Cliente</option>
                <?php
                    require_once '../config/DB.php';
                    $db=DB::conectar();
                    $sql="select * from proyectos";
                    $ps=$db->prepare($sql);
                    $ps->execute();
                    $filas = $ps->fetchAll();
                    foreach($filas as $f){
                ?>
                <option value="<?=$f[0]?>"><?=$f[2]?></option>
                <?php
                    }
                ?>
            </select><br>
            <label>Titulo:</label><br>
            <input type="text" name="txtTit" placeHolder="Titulo"><br>
            <label>Descripcion:</label><br>
            <input type="text" name="txtDes" placeHolder="Descripción"><br>
            <label>Fecha de Inicio:</label><br>
            <input type="date" name="fechai" value="<?=isset($tarea) ? $tarea->getFechainicion()->format('Y-m-d') : ''?>"><br>
            <label>Fecha Final:</label><br>
            <input type="date" name="fechaf" value="<?=isset($tarea) ? $tarea->getFechafin()->format('Y-m-d') : ''?>"><br>
            <label>Estado:</label><br>
            <select name="cbxEst" >
                <option value="">Estado</option>
                <option value="pendiente" <?= (isset($tarea) && $tarea->getEstado() == 'pendiente') ? 'selected' : '' ?>>Pendiente</option>
                <option value="progreso" <?= (isset($tarea) && $tarea->getEstado() == 'progreso') ? 'selected' : '' ?>>Progreso</option>
                <option value="finalizado" <?= (isset($tarea) && $tarea->getEstado() == 'finalizado') ? 'selected' : '' ?>>Finalizado</option>
            </select><br>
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
                <option value="<?=$f[0]?>"><?=$f[1]?></option>
                <?php
                    }
                ?>
            </select><br><br>

            <div class="button-group">
                <button type="submit" class="btn-submit btn-primary">Guardar</button>
                <a href="index.php?accion=cargartareas" class="btn-submit btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>