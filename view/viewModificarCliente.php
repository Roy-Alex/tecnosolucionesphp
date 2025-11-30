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
        <form action="index.php?accion=modificarcliente" method="post">
            <input type="hidden" name="txtId" value="<?=isset($cliente) ? $cliente->getIdcliente() : ''?>"><br>
            <label>Nombre:</label><br>
            <input type="text" name="txtNom" placeHolder="Nombre" value="<?=isset($cliente) ? $cliente->getNombre() : ''?>"><br>
            <label>Apellido:</label><br>
            <input type="text" name="txtApe" placeHolder="Apellido" value="<?=isset($cliente) ? $cliente->getApellido() : ''?>"><br>
            <label>Dni:</label><br>
            <input type="text" name="txtDni" placeHolder="Dni" value="<?=isset($cliente) ? $cliente->getDni() : ''?>"><br>
            <label>Telefono:</label><br>
            <input type="text" name="txtTel" placeHolder="Telefono"value="<?=isset($cliente) ? $cliente->getTelefono() : ''?>"><br>
            <label>Correo:</label><br>
            <input type="email" name="txtCor" placeHolder="Correo" value="<?=isset($cliente) ? $cliente->getCorreo() : ''?>"><br>
            <label>Dirección:</label><br>
            <input type="text" name="txtDir" placeHolder="Dirección" value="<?=isset($cliente) ? $cliente->getDireccion() : ''?>"><br>
            <label>Fecha de Registro:</label><br>
            <input type="date" name="fecha" value="<?= isset($cliente) ? date('Y-m-d', strtotime($cliente->getFecharegistro())) : '' ?>"><br>

            <div class="button-group">
                <button type="submit" class="btn-submit btn-primary">Actualizar</button>
                <a href="index.php?accion=cargarclientes" class="btn-submit btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>