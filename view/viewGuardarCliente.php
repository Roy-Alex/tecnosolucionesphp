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
        <h1>Inserción de Clientes</h1>
        <hr>
        <form action="index.php?accion=guardarcliente" method="post">
            <label>Nombre:</label><br>
            <input type="text" name="txtNom" placeHolder="Nombre"><br>
            <label>Apellido:</label><br>
            <input type="text" name="txtApe" placeHolder="Apellido"><br>
            <label>Dni:</label><br>
            <input type="text" name="txtDni" placeHolder="Dni"><br>
            <label>Telefono:</label><br>
            <input type="text" name="txtTel" placeHolder="Telefono"><br>
            <label>Correo:</label><br>
            <input type="email" name="txtCor" placeHolder="Correo"><br>
            <label>Dirección:</label><br>
            <input type="text" name="txtDir" placeHolder="Dirección"><br>
            <label>Fecha registro:</label><br>
            <input type="date" name="fecha" value="<?= isset($cliente) ? date('Y-m-d', strtotime($cliente->getFecharegistro())) : '' ?>"><br><br>

            <div class="button-group">
                <button type="submit" class="btn-submit btn-primary">Guardar</button>
                <a href="index.php?accion=cargarclientes" class="btn-submit btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>