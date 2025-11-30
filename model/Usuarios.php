<?php
    class Usuarios{
        private $idusuario;
        private $nombre;
        private $apellido;
        private $correo;
        private $clave;
        private $rol;
        private $estado;
        private $fecharegistro;

        public function getIdusuario(){return $this->idusuario;}
        public function setIdusuario($idusuario){$this->idusuario = $idusuario;}

        public function getNombre(){return $this->nombre;}
        public function setNombre($nombre){$this->nombre = $nombre;}

        public function getApellido(){return $this->apellido;}
        public function setApellido($apellido){$this->apellido = $apellido;}

        public function getCorreo(){return $this->correo;}
        public function setCorreo($correo){$this->correo = $correo;}

        public function getClave(){return $this->clave;}
        public function setClave($clave){$this->clave = $clave;}

        public function getRol(){return $this->rol;}
        public function setRol($rol){$this->rol = $rol;}

        public function getEstado(){return $this->estado;}
        public function setEstado($estado){$this->estado = $estado;}

        public function getFecharegistro(){return $this->fecharegistro;}
        public function setFecharegistro($fecharegistro){$this->fecharegistro = $fecharegistro;}
    }
?>