<?php 
    if (session_status() == PHP_SESSION_NONE) { session_start(); }
    if (!isset($_SESSION['idusuario'])) { header('location: index.php?accion=mostrarLogin'); exit; }

    $nombreUsuario = $_SESSION['nombreusuario'] ?? 'Usuario';
    $rolUsuario = $_SESSION['rol'] ?? 'invitado'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Principal - TecnoSoluciones</title>
    <link rel="stylesheet" href="../estilos/estilosnav.css">
    <link rel="stylesheet" href="../estilos/estilosmenu.css">
</head>
<body>

    <?php 
        include 'nav.php'; 
    ?>

    <div>
        <h1>¡Bienvenido al Sistema!</h1>
        <p>Utiliza la barra de navegación de arriba para acceder a las secciones.</p>
        
        </div>
</body>
</html>