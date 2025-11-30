<?php 
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $nombreUsuario = $_SESSION['nombreusuario'] ?? 'Usuario';
    $rolUsuario = $_SESSION['rol'] ?? 'invitado'; 
?>
<header class="internal-nav">
    <nav>
        <ul>
            <li>
                <strong>Bienvenido, <?php echo htmlspecialchars($nombreUsuario); ?></strong> 
                (<?php echo htmlspecialchars(ucfirst($rolUsuario)); ?>)
            </li>
            |
            <li><a href="index.php?accion=mostrarMenu">Inicio (Menú)</a></li>
            |
            <li><a href="index.php?accion=cargarclientes">Clientes</a></li>
            |
            <li><a href="index.php?accion=cargarproyectos">Proyectos</a></li>
            |
            <li><a href="index.php?accion=cargartareas">Tareas</a></li>
            |
            <?php 
            if ($rolUsuario === 'administrador'): 
            ?>
            <li><a href="index.php?accion=cargarusuarios">Usuarios</a></li>
            |
            <?php endif; ?>
            
            <li>
                <a href="index.php?accion=generarReporteProyectos" target="_blank">Reporte (PDF)</a>
            </li>
            |
            <li><a href="index.php?accion=cerrarSesion">Cerrar Sesión</a></li>
        </ul>
    </nav>
    <hr>
</header>