<?php
    require_once '../model/ClienteModel.php';
    class ClienteController{
        public function verificarSesion(){
            if(session_status() == PHP_SESSION_NONE){session_start(); }
            if (!isset($_SESSION['idusuario'])) {
                header('location: index.php?accion=mostrarlogin');
            }
        }

        public function cargar(){
            $this->verificarSesion();
            
            $model = new ClienteModel();
            $clientes = $model->cargar();
            require '../view/viewCargarClientes.php';
        }

        public function guardar(){
            $this->verificarSesion();

            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new ClienteModel();
                $cliente = new Clientes();
                $cliente->setNombre($_POST['txtNom']);
                $cliente->setApellido($_POST['txtApe']);
                $cliente->setDni($_POST['txtDni']);
                $cliente->setTelefono($_POST['txtTel']);
                $cliente->setCorreo($_POST['txtCor']);
                $cliente->setDireccion($_POST['txtDir']);
                $cliente->setFecharegistro($_POST['fecha']);
                $model->guardar($cliente);
                header('location: index.php');
            }else{
                require '../view/viewGuardarCliente.php';
            }
        }

        public function borrar(){
            $this->verificarSesion();

            if (isset($_GET['idcli'])) {
                $model = new ClienteModel();
                $model->borrar($_GET['idcli']);
                header('location: index.php');
            }
        }

        public function modificar(){
            $this->verificarSesion();

            $model = new ClienteModel();
            if ($_SERVER['REQUEST_METHOD']=='POST') {
                $model = new ClienteModel();
                $cliente = new Clientes();
                $cliente->setIdcliente($_POST['txtId']);
                $cliente->setNombre($_POST['txtNom']);
                $cliente->setApellido($_POST['txtApe']);
                $cliente->setDni($_POST['txtDni']);
                $cliente->setTelefono($_POST['txtTel']);
                $cliente->setCorreo($_POST['txtCor']);
                $cliente->setDireccion($_POST['txtDir']);
                $cliente->setFecharegistro($_POST['fecha']);
                $model->modificar($cliente);
                header('location: index.php');
            }else{
                $cliente = $model->buscar($_GET['idcli']);
                require '../view/viewModificarCliente.php';
            }
        }
    }
?>