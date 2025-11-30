<?php
    class Proyectos{
        private $idproyecto;
        private $idcliente;
        private $nombre;
        private $descripcion;
        private $fechainicio;
        private $fechafin;
        private $estado;
        private $presupuesto;
        private $idusuario;

        public function getIdproyecto(){return $this->idproyecto;}
        public function setIdproyecto($idproyecto){$this->idproyecto = $idproyecto;}

        public function getIdcliente(){return $this->idcliente;}
        public function setIdcliente($idcliente){$this->idcliente = $idcliente;}

        public function getNombre(){return $this->nombre;}
        public function setNombre($nombre){$this->nombre = $nombre;}

        public function getDescripcion(){return $this->descripcion;}
        public function setDescripcion($descripcion){$this->descripcion = $descripcion;}

        public function getFechainicio(){return $this->fechainicio;}
        public function setFechainicio($fechainicio){$this->fechainicio = $fechainicio;}

        public function getFechafin(){return $this->fechafin;}
        public function setFechafin($fechafin){$this->fechafin = $fechafin;}

        public function getEstado(){return $this->estado;}
        public function setEstado($estado){$this->estado = $estado;}

        public function getPresupuesto(){return $this->presupuesto;}
        public function setPresupuesto($presupuesto){$this->presupuesto = $presupuesto;}

        public function getIdusuario(){return $this->idusuario;}
        public function setIdusuario($idusuario){$this->idusuario = $idusuario;}
    }
?>