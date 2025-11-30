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
        <h1>Inserción de Usuarios</h1>
        <hr>
        <form action="index.php?accion=guardarusuario" method="post">
            <label>Nombre:</label><br>
            <input type="text" name="txtNom" placeHolder="Nombre"><br>
            <label>Apellido:</label><br>
            <input type="text" name="txtApe" placeHolder="Apellido"><br>
            <label>Correo:</label><br>
            <input type="text" name="txtCor" placeHolder="Correo"><br>
            <label>Clave:</label><br>
            <input type="text" name="txtCla" placeHolder="Clave"><br>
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
            <input type="date" name="fecha" value="<?= isset($usuario) ? $usuario->getFecharegistro()->format('Y-m-d') : '' ?>"><br><br>

            <div class="button-group">
                <button type="submit" class="btn-submit btn-primary">Guardar</button>
                <a href="index.php?accion=cargarusuarios" class="btn-submit btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>