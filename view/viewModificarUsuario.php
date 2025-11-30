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
        <h1>Modificar Usuario</h1>
        <hr>
        <form action="index.php?accion=modificarusuario" method="post">
            <input type="hidden" name="txtId" value="<?= isset($usuario) ? $usuario->getIdusuario() : '' ?>">
            <label>Nombre:</label><br>
            <input type="text" name="txtNom" placeHolder="Nombre" value="<?= isset($usuario) ? $usuario->getNombre() : '' ?>"><br>
            <label>Apellido:</label><br>
            <input type="text" name="txtApe" placeHolder="Apellido" value="<?= isset($usuario) ? $usuario->getApellido() : '' ?>"><br>
            <label>Correo:</label><br>
            <input type="text" name="txtCor" placeHolder="Correo" value="<?= isset($usuario) ? $usuario->getCorreo() : '' ?>"><br>
            <label>Clave:</label><br>
            <input type="text" name="txtCla" placeHolder="Clave" value="<?= isset($usuario) ? $usuario->getClave() : '' ?>"><br>
            <label>Rol:</label><br>
            <select name="cbxRol" >
                <option value="">Rol</option>
                <option value="administrador" <?= (isset($usuario) && $usuario->getRol() == 'administrador') ? 'selected' : '' ?>>Administrador</option>
                <option value="empleado" <?= (isset($usuario) && $usuario->getRol() == 'empleado') ? 'selected' : '' ?>>Empleado</option>
            </select><br>
            <label>Estado:</label><br>
            <select name="cbxEst">
                <option value="">Estado</option>
                <option value="activo" <?= (isset($usuario) && $usuario->getEstado() == 'activo') ? 'selected' : '' ?>>Activo</option>
                <option value="inactivo" <?= (isset($usuario) && $usuario->getEstado() == 'inactivo') ? 'selected' : '' ?>>Inactivo</option>
            </select><br>
            <label>Fecha de Registro:</label><br>
            <input type="date" name="fecha" value="<?= isset($usuario) ? $usuario->getFecharegistro() : '' ?>">

            <div class="button-group">
                <button type="submit" class="btn-submit btn-primary">Actualizar</button>
                <a href="index.php?accion=cargarusuarios" class="btn-submit btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>