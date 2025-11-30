<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../estilos/estilosLogin.css">
</head>
<body>
    <div class="login-container">
        <h1>Acceso al Sistema Tecno Soluciones S.A.</h1>
        <?php 
            if (isset($_SESSION['login_error'])){ 
        ?>
        <p style="color: red; border: 1px solid red; padding: 10px;">Error: 
            <?php 
                echo htmlspecialchars($_SESSION['login_error']); 
            ?>
            <?php 
                unset($_SESSION['login_error']); 
            ?>
        </p>
        <?php 
            } 
        ?>
        <form action="index.php?accion=validarAcceso" method="post">
            <label for="txtCor">Correo Electrónico:</label><br>
            <input type="email" id="txtCor" name="txtCor" required><br><br>
            <label for="txtCla">Contraseña:</label><br>
            <input type="password" id="txtCla" name="txtCla" required><br><br>

            <button type="Submit">Iniciar Sesión</button>
        </form>
    </div>
</body>
</html>