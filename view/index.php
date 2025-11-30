<?php
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    require_once '../controller/UsuarioController.php';
    require_once '../controller/CLienteController.php';
    require_once '../controller/ProyectoController.php';
    require_once '../controller/TareaController.php';
    require_once '../controller/ReporteController.php';

    $accion = $_GET['accion'] ?? null;

    if (!isset($_SESSION['idusuario'])) {
        if ($accion !== 'validarAcceso') {
            $accion = 'mostrarlogin';
        }
    } else if($accion === null){
        $accion = 'mostrarMenu';
    }
    
    switch($accion){
        case 'mostrarMenu':
            require '../view/viewMenu.php';
            break;
        case 'mostrarlogin': 
            $controller = new UsuarioController();
            $controller->mostrarLogin(); 
            break;
        case 'validarAcceso': 
            $controller = new UsuarioController();
            $controller->validarAcceso();
            break;
        case 'cerrarSesion': 
            $controller = new UsuarioController();
            $controller->cerrarSesion();
            break;
        case 'generarReporteProyectos':
            $controller = new ReporteController();
            $controller->generarReporteProyectos();
            break;
        case 'cargarusuarios':
            $controller = new UsuarioController();
            $controller->cargar();
            break;
        case 'guardarusuario':
            $controller = new UsuarioController();
            $controller->guardar();
            break;
        case 'modificarusuario':
            $controller = new UsuarioController();
            $controller->modificar();
            break;
        case 'borrarusuario':
            $controller = new UsuarioController();
            $controller->borrar();
            break;
        case 'cargarclientes':
            $controller = new ClienteController();
            $controller->cargar();
            break;
        case 'guardarcliente':
            $controller = new ClienteController();
            $controller->guardar();
            break;
        case 'modificarcliente':
            $controller = new ClienteController();
            $controller->modificar();
            break;
        case 'borrarcliente':
            $controller = new ClienteController();
            $controller->borrar();
            break;
        case 'cargarproyectos':
            $controller = new ProyectoController();
            $controller->cargar();
            break;
        case 'guardarproyecto':
            $controller = new ProyectoController();
            $controller->guardar();
            break;
        case 'modificarproyecto':
            $controller = new ProyectoController();
            $controller->modificar();
            break;
        case 'borrarproyecto':
            $controller = new ProyectoController();
            $controller->borrar();
            break;
        case 'cargartareas':
            $controller = new TareaController();
            $controller->cargar();
            break;
        case 'guardartarea':
            $controller = new TareaController();
            $controller->guardar();
            break;
        case 'modificartarea':
            $controller = new TareaController();
            $controller->modificar();
            break;
        case 'borrartarea':
            $controller = new TareaController();
            $controller->borrar();
            break;

        default:
            if (isset($_SESSION['idusuario'])) {
                header('location: index.php?accion=mostrar');
            }
            break;
    }
?>