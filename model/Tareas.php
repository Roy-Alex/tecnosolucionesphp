<?php
    class Tareas{
        private $idtarea;
        private $idproyecto;
        private $titulo;
        private $descripcion;
        private $fechainicio;
        private $fechafin;
        private $estado;
        private $idusuario;

        public function getIdtarea(){return $this->idtarea;}
        public function setIdtarea($idtarea){$this->idtarea = $idtarea;}

        public function getIdproyecto(){return $this->idproyecto;}
        public function setIdproyecto($idproyecto){$this->idproyecto = $idproyecto;}

        public function getTitulo(){return $this->titulo;}
        public function setTitulo($titulo){$this->titulo = $titulo;}

        public function getDescripcion(){return $this->descripcion;}
        public function setDescripcion($descripcion){$this->descripcion = $descripcion;}

        public function getFechainicio(){return $this->fechainicio;}
        public function setFechainicio($fechainicio){$this->fechainicio = $fechainicio;}

        public function getFechafin(){return $this->fechafin;}
        public function setFechafin($fechafin){$this->fechafin = $fechafin;}

        public function getEstado(){return $this->estado;}
        public function setEstado($estado){$this->estado = $estado;}

        public function getIdusuario(){return $this->idusuario;}
        public function setIdusuario($idusuario){$this->idusuario = $idusuario;}
    }
?>