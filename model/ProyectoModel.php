<?php
    require_once '../config/DB.php';
    require_once 'Proyectos.php';

    class ProyectoModel{
        private $db;

        public function __construct(){
            $this->db=DB::conectar();
        }

        public function cargar(){
            $sql = "select * from proyectos";
            $ps = $this->db->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            $proyectos = array();
            foreach($filas as $f){
                $pro = new Proyectos();
                $pro->setIdproyecto($f[0]);
                $pro->setIdcliente($f[1]);
                $pro->setNombre($f[2]);
                $pro->setDescripcion($f[3]);
                $pro->setFechainicio($f[4]);
                $pro->setFechafin($f[5]);
                $pro->setEstado($f[6]);
                $pro->setPresupuesto($f[7]);
                $pro->setIdusuario($f[8]);
                array_push($proyectos, $pro);
            }
            return $proyectos;
        }

        public function guardar(Proyectos $proyecto){
            $sql = 'insert into proyectos (idcliente, nombre, descripcion, fechainicio, fechafin, estado, presupuesto, idusuario) 
                    values (:idcli, :nom, :de, :feci, :fecf, :est, :pre, :idusu)';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idcli', $proyecto->getIdcliente());
            $ps->bindParam(':nom', $proyecto->getNombre());
            $ps->bindParam(':de', $proyecto->getDescripcion());
            $ps->bindParam(':feci', $proyecto->getFechainicio());
            $ps->bindParam(':fecf', $proyecto->getFechafin());
            $ps->bindParam(':est', $proyecto->getEstado());
            $ps->bindParam(':pre', $proyecto->getPresupuesto());
            $ps->bindParam(':idusu', $proyecto->getIdusuario());
            $ps->execute();
        }

        public function borrar($idpro){
            $sql = 'delete from proyectos where idproyecto=:idpro';
            $ps=$this->db->prepare($sql);
            $ps->bindParam(':idpro', $idpro);
            $ps->execute();
        }

        public function modificar(Proyectos $proyecto){
            $sql = 'UPDATE proyectos set idcliente=:idcli, nombre=:nom, descripcion=:de, fechainicio=:feci, 
                    fechafin=:fecf, estado=:est, presupuesto=:pre, idusuario=:idusu 
                    where idproyecto=:idpro';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idcli', $proyecto->getIdcliente());
            $ps->bindParam(':nom', $proyecto->getNombre());
            $ps->bindParam(':de', $proyecto->getDescripcion());
            $ps->bindParam(':feci', $proyecto->getFechainicio());
            $ps->bindParam(':fecf', $proyecto->getFechafin());
            $ps->bindParam(':est', $proyecto->getEstado());
            $ps->bindParam(':pre', $proyecto->getPresupuesto());
            $ps->bindParam(':idusu', $proyecto->getIdusuario());
            $ps->bindParam(':idpro', $proyecto->getIdproyecto());
            $ps->execute();
        }

        public function buscar($idpro){
            $sql = 'select * from proyectos where idproyecto=:idpro';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idpro', $idpro);
            $ps->execute();
            $fila = $ps->fetch();
            if (!$fila) {
                return null;
            }
            $p = new Proyectos();
            $p->setIdproyecto($fila[0]);
            $p->setIdcliente($fila[1]);
            $p->setNombre($fila[2]);
            $p->setDescripcion($fila[3]);
            $p->setFechainicio($fila[4]);
            $p->setFechafin($fila[5]);
            $p->setEstado($fila[6]);
            $p->setPresupuesto($fila[7]);
            $p->setIdusuario($fila[8]);
            return $p;
        }

        public function obtenerTodosLosProyectosConCliente() {
            $sql = "SELECT p.nombre AS proyecto_nombre, 
                    p.presupuesto, 
                    p.estado, 
                    c.nombre AS cliente_nombre, 
                    c.apellido AS cliente_apellido
                FROM proyectos p
                JOIN clientes c ON p.idcliente = c.idcliente
                ORDER BY p.fechainicio DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
?>