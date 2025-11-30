<?php
    require_once '../model/ProyectoModel.php';
    class ProyectoController{
        public function verificarSesion(){
            if(session_status() == PHP_SESSION_NONE){session_start(); }
            if (!isset($_SESSION['idusuario'])) {
                header('location: index.php?accion=mostrarlogin');
            }
        }

        public function cargar(){
            $this->verificarSesion();

            $model = new ProyectoModel();
            $proyectos = $model->cargar();
            require '../view/viewCargarProyectos.php';
        }

        public function guardar(){
            $this->verificarSesion();

            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new ProyectoModel();
                $proyecto = new Proyectos();
                $proyecto->setIdcliente($_POST['txtIdcli']);
                $proyecto->setNombre($_POST['txtNom']);
                $proyecto->setDescripcion($_POST['txtDes']);
                $proyecto->setFechainicio($_POST['fechai']);
                $proyecto->setFechafin($_POST['fechaf']);
                $proyecto->setEstado($_POST['cbxEst']);
                $proyecto->setPresupuesto($_POST['precio']);
                $proyecto->setIdusuario($_POST['txtIdusu']);
                $model->guardar($proyecto);
                header('location: index.php');
            }else{
                require '../view/viewGuardarProyecto.php';
            }
        }

        public function borrar(){
            $this->verificarSesion();

            if (isset($_GET['idpro'])) {
                $model = new ProyectoModel();
                $model->borrar($_GET['idpro']);
                header('location: index.php');
            }
        }

        public function modificar(){
            $this->verificarSesion();

            $model = new ProyectoModel();
            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new ProyectoModel();
                $proyecto = new Proyectos();
                $proyecto->setIdproyecto($_POST['txtId']);
                $proyecto->setIdcliente($_POST['txtIdcli']);
                $proyecto->setNombre($_POST['txtNom']);
                $proyecto->setDescripcion($_POST['txtDes']);
                $proyecto->setFechainicio($_POST['fechai']);
                $proyecto->setFechafin($_POST['fechaf']);
                $proyecto->setEstado($_POST['cbxEst']);
                $proyecto->setPresupuesto($_POST['precio']);
                $proyecto->setIdusuario($_POST['txtIdusu']);
                $model->modificar($proyecto);
                header('location: index.php');
            }else{
                $proyecto = $model->buscar($_GET['idpro']);
                require '../view/viewModificarProyecto.php';
            }
        }
    }
?>