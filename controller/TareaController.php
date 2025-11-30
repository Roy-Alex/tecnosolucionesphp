<?php
    require_once '../model/TareaModel.php';
    class TareaController{
        public function verificarSesion(){
            if(session_status() == PHP_SESSION_NONE){session_start(); }
            if (!isset($_SESSION['idusuario'])) {
                header('location: index.php?accion=mostrarlogin');
            }
        }

        public function cargar(){
            $this->verificarSesion();

            $model = new TareaModel();
            $tareas = $model->cargar();
            require '../view/viewCargarTareas.php';
        }

        public function guardar(){
            $this->verificarSesion();

            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new TareaModel();
                $tarea = new Tareas();
                $tarea->setIdproyecto($_POST['txtIdpro']);
                $tarea->setTitulo($_POST['txtTit']);
                $tarea->setDescripcion($_POST['txtDes']);
                $tarea->setFechainicio($_POST['fechai']);
                $tarea->setFechafin($_POST['fechaf']);
                $tarea->setEstado($_POST['cbxEst']);
                $tarea->setIdusuario($_POST['txtIdusu']);
                $model->guardar($tarea);
                header('location: index.php');
            }else{
                require '../view/viewGuardarTarea.php';
            }
        }

        public function borrar(){
            $this->verificarSesion();

            if (isset($_GET['idtar'])) {
                $model = new TareaModel();
                $model->borrar($_GET['idtar']);
                header('location: index.php');
            }
        }

        public function modificar(){
            $this->verificarSesion();

            $model = new TareaModel();
            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new TareaModel();
                $tarea = new Tareas();
                $tarea->setIdtarea($_POST['txtId']);
                $tarea->setIdproyecto($_POST['txtIdpro']);
                $tarea->setTitulo($_POST['txtTit']);
                $tarea->setDescripcion($_POST['txtDes']);
                $tarea->setFechainicio($_POST['fechai']);
                $tarea->setFechafin($_POST['fechaf']);
                $tarea->setEstado($_POST['cbxEst']);
                $tarea->setIdusuario($_POST['txtIdusu']);
                $model->modificar($tarea);
                header('location: index.php');
            }else{
                $tarea = $model->buscar($_GET['idtar']);
                require '../view/viewModificarTarea.php';
            }
        }
    }
?>