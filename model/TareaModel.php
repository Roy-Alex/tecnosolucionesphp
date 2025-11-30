<?php
    require_once '../config/DB.php';
    require_once 'Tareas.php';

    class TareaModel{
        private $db;
        public function __construct(){
            $this->db=DB::conectar();
        }

        public function cargar(){
            $sql = "select * from tareas";
            $ps = $this->db->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            $tareas = array();
            foreach($filas as $f){
                $tar = new Tareas();
                $tar->setIdtarea($f[0]);
                $tar->setIdproyecto($f[1]);
                $tar->setTitulo($f[2]);
                $tar->setDescripcion($f[3]);
                $tar->setFechainicio($f[4]);
                $tar->setFechafin($f[5]);
                $tar->setEstado($f[6]);
                $tar->setIdusuario($f[7]);
                array_push($tareas, $tar);
            }
            return $tareas;
        }

        public function guardar(Tareas $tarea){
            $sql = 'insert into tareas (idproyecto, titulo, descripcion, fechainicio, fechafin, estado, idusuario) 
                    values (:idpro, :tit, :des, :feci, :fecf, :est, :idusu)';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idpro', $tarea->getIdproyecto());
            $ps->bindParam(':tit', $tarea->getTitulo());
            $ps->bindParam(':des', $tarea->getDescripcion());
            $ps->bindParam(':feci', $tarea->getFechainicio());
            $ps->bindParam(':fecf', $tarea->getFechafin());
            $ps->bindParam(':est', $tarea->getEstado());
            $ps->bindParam(':idusu', $tarea->getIdusuario());
            $ps->execute();
        }

        public function borrar($idtar){
            $sql = 'delete from tareas where idtarea=:idtar';
            $ps=$this->db->prepare($sql);
            $ps->bindParam(':idtar', $idtar);
            $ps->execute();
        }

        public function modificar(Tareas $tarea){
            $sql = 'update tareas set idproyecto=:idpro, titulo=:tit, descripcion=:de, 
                    fechainicio=:feci, fechafin=:fecf, estado=:est, idusuario=:idusu
                    where idtarea=:idtar';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idpro', $tarea->getIdproyecto());
            $ps->bindParam(':tit', $tarea->getTitulo());
            $ps->bindParam(':de', $tarea->getDescripcion());
            $ps->bindParam(':feci', $tarea->getFechainicio());
            $ps->bindParam(':fecf', $tarea->getFechafin());
            $ps->bindParam(':est', $tarea->getEstado());
            $ps->bindParam(':idusu', $tarea->getIdusuario());
            $ps->bindParam(':idtar', $tarea->getIdtarea());
            $ps->execute();
        }

        public function buscar($idtar){
            $sql = 'SELECT * from tareas where idtarea=:idtar';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idtar', $idtar);
            $ps->execute();
            $fila = $ps->fetch();
            if (!$fila) {
                return null;
            }
            $t = new Tareas();
            $t->setIdtarea($fila[0]);
            $t->setIdproyecto($fila[1]);
            $t->setTitulo($fila[2]);
            $t->setDescripcion($fila[3]);
            $t->setFechainicio($fila[4]);
            $t->setFechafin($fila[5]);
            $t->setEstado($fila[6]);
            $t->setIdusuario($fila[7]);
            return $t;
        }
    }
?>