<?php
    class Clientes{
        private $idcliente;
        private $nombre;
        private $apellido;
        private $dni;
        private $telefono;
        private $correo;
        private $direccion;
        private $fecharegistro;

        public function getIdcliente(){return $this->idcliente;}
        public function setIdcliente($idcliente){$this->idcliente = $idcliente;}

        public function getNombre(){return $this->nombre;}
        public function setNombre($nombre){$this->nombre = $nombre;}

        public function getApellido(){return $this->apellido;}
        public function setApellido($apellido){$this->apellido = $apellido;}

        public function getDni(){return $this->dni;}
        public function setDni($dni){$this->dni = $dni;}

        public function getTelefono(){return $this->telefono;}
        public function setTelefono($telefono){$this->telefono = $telefono;}

        public function getCorreo(){return $this->correo;}
        public function setCorreo($correo){$this->correo =$correo;}

        public function getDireccion(){return $this->direccion;}
        public function setDireccion($direccion){$this->direccion = $direccion;}

        public function getFecharegistro(){return $this->fecharegistro;}
        public function setFecharegistro($fecharegistro){$this->fecharegistro = $fecharegistro;}
    }
?>