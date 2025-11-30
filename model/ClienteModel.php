<?php
    require_once '../config/DB.php';
    require_once 'Clientes.php';

    class ClienteModel{
        private $db;

        public function __construct(){
            $this->db=DB::conectar();
        }

        public function cargar(){
            $sql = "select * from clientes";
            $ps = $this->db->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            $clientes = array();
            foreach($filas as $f){
                $cli = new Clientes();
                $cli->setIdcliente($f[0]);
                $cli->setNombre($f[1]);
                $cli->setApellido($f[2]);
                $cli->setDni($f[3]);
                $cli->setTelefono($f[4]);
                $cli->setCorreo($f[5]);
                $cli->setDireccion($f[6]);
                $cli->setFecharegistro($f[7]);
                array_push($clientes, $cli);
            }
            return $clientes;
        }

        public function guardar(Clientes $cliente){
            $sql = 'insert into clientes (nombre, apellido, dni, telefono, correo, direccion, fecharegistro) 
                    values (:nom, :ape, :dni, :tel, :cor, :dir, :fec)';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombre());
            $ps->bindParam(':ape', $cliente->getApellido());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->bindParam(':tel', $cliente->getTelefono());
            $ps->bindParam(':cor', $cliente->getCorreo());
            $ps->bindParam(':dir', $cliente->getDireccion());
            $ps->bindParam(':fec', $cliente->getFecharegistro());
            $ps->execute();
        }

        public function borrar($idcli){
            $sql = 'delete from clientes where idcliente=:idcli';
            $ps=$this->db->prepare($sql);
            $ps->bindParam(':idcli', $idcli);
            $ps->execute();
        }

        public function modificar(Clientes $cliente){
            $sql = 'update clientes set nombre=:nom, apellido=:ape, dni=:dni, telefono=:tel, correo=:cor, direccion=:dir, fecharegistro=:fec 
                    where idcliente=:idcli';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombre());
            $ps->bindParam(':ape', $cliente->getApellido());
            $ps->bindParam(':dni', $cliente->getDni());
            $ps->bindParam(':tel', $cliente->getTelefono());
            $ps->bindParam(':cor', $cliente->getCorreo());
            $ps->bindParam(':dir', $cliente->getDireccion());
            $ps->bindParam(':fec', $cliente->getFecharegistro());
            $ps->bindParam(':idcli', $cliente->getIdcliente());
            $ps->execute();
        }

        public function buscar($idcli){
            $sql = 'select * from clientes where idcliente=:idcli';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idcli', $idcli);
            $ps->execute();

            $fila = $ps->fetch();

            if (!$fila) {
                return null;
            }
            $c = new Clientes();
            $c->setIdcliente($fila[0]);
            $c->setNombre($fila[1]);
            $c->setApellido($fila[2]);
            $c->setDni($fila[3]);
            $c->setTelefono($fila[4]);
            $c->setCorreo($fila[5]);
            $c->setDireccion($fila[6]);
            $c->setFecharegistro($fila[7]);
            return $c;
        }
    }
?>