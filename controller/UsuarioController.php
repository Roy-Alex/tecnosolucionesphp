<?php
    require_once '../model/UsuarioModel.php';
    require_once '../model/Usuarios.php';
    class UsuarioController{

        public function validarAcceso(){
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $correo = $_POST['txtCor'] ?? '';
                $clave = $_POST['txtCla'] ?? '';
                $model = new UsuarioModel();
                $data = $model->login($correo, $clave);
                if ($data) {
                    $_SESSION['idusuario'] = $data['idusuario'];
                    $_SESSION['nombre'] = $data['nombre'];
                    $_SESSION['rol'] = $data['rol'];
                    header('location: index.php?accion=mostrarMenu');
                    exit;
                } else {
                    $_SESSION['login_error'] = "Credenciales invalidas o usuario inactivo.";
                    header('location: index.php?accion=mostrarlogin');
                    exit;
                }
            } else {
                require '../view/viewLogin.php';
            }
        }

        public function mostrarlogin(){
            require '../view/viewLogin.php';
        }

        public function cerrarSesion(){
            session_start();
            session_unset();
            session_destroy();
            header('location: ../tecno.html');
        }

        public function cargar(){
            $model = new UsuarioModel();
            $usuarios = $model->cargar();
            require '../view/viewCargarUsuarios.php';
        }

        public function guardar(){
            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new UsuarioModel();
                $usuario = new Usuarios();
                $usuario->setNombre($_POST['txtNom']);
                $usuario->setApellido($_POST['txtApe']);
                $usuario->setCorreo($_POST['txtCor']);
                $usuario->setClave($_POST['txtCla']);
                $usuario->setRol($_POST['cbxRol']);
                $usuario->setEstado($_POST['cbxEst']);
                $usuario->setFecharegistro($_POST['fecha']);
                $model->guardar($usuario);
                header('location: index.php');
            }else{
                require '../view/viewGuardarUsuario.php';
            }
        }

        public function borrar(){
            if (isset($_GET['idusu'])) {
                $model = new UsuarioModel();
                $model->borrar($_GET['idusu']);
                header('location: index.php');
            }
        }

        public function modificar(){
            $model = new UsuarioModel();
            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new UsuarioModel();
                $usuario = new Usuarios();
                $usuario->setIdusuario($_POST['txtId']);
                $usuario->setNombre($_POST['txtNom']);
                $usuario->setApellido($_POST['txtApe']);
                $usuario->setCorreo($_POST['txtCor']);
                $usuario->setClave($_POST['txtCla']);
                $usuario->setRol($_POST['cbxRol']);
                $usuario->setEstado($_POST['cbxEst']);
                $usuario->setFecharegistro($_POST['fecha']);
                $model->modificar($usuario);
                header('location: index.php');
            }else{
                $usuario = $model->buscar($_GET['idusu']);
                require '../view/viewModificarUsuario.php';
            }
        }
    }
?>