<?php
    require_once '../config/DB.php';
    require_once 'Usuarios.php';

    class UsuarioModel{
        private $db;
        public function __construct(){
            $this->db=DB::conectar();
        }

        public function cargar(){
            $sql = "select * from usuarios";
            $ps = $this->db->prepare($sql);
            $ps->execute();
            $filas = $ps->fetchAll();
            $usuarios = array();
            foreach($filas as $f){
                $usu = new Usuarios();
                $usu->setIdusuario($f[0]);
                $usu->setNombre($f[1]);
                $usu->setApellido($f[2]);
                $usu->setCorreo($f[3]);
                $usu->setClave($f[4]);
                $usu->setRol($f[5]);
                $usu->setEstado($f[6]);
                $usu->setFecharegistro($f[7]);
                array_push($usuarios, $usu);
            }
            return $usuarios;
        }

        public function guardar(Usuarios $usuario){
            $sql = 'insert into usuarios (nombre, apellido, correo, clave, rol, estado, fecharegistro) 
                    values (:nom, :ape, :cor, :cla, :rol, :est, :fec)';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':nom', $usuario->getNombre());
            $ps->bindParam(':ape', $usuario->getApellido());
            $ps->bindParam(':cor', $usuario->getCorreo());
            $ps->bindParam(':cla', $usuario->getClave());
            $ps->bindParam(':rol', $usuario->getRol());
            $ps->bindParam(':est', $usuario->getEstado());
            $ps->bindParam(':fec', $usuario->getFecharegistro());
            $ps->execute();
        }

        public function borrar($idusu){
            $sql = 'delete from usuarios where idusuario=:idusu';
            $ps=$this->db->prepare($sql);
            $ps->bindParam(':idusu', $idusu);
            $ps->execute();
        }

        public function modificar(Usuarios $usuario){
            $sql = 'update usuarios set nombre=:nom, apellido=:ape, correo=:cor, clave=:cla, rol=:rol, estado=:est, fecharegistro=:fec 
                    where idusuario=:idusu';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':nom', $usuario->getNombre());
            $ps->bindParam(':ape', $usuario->getApellido());
            $ps->bindParam(':cor', $usuario->getCorreo());
            $ps->bindParam(':cla', $usuario->getClave());
            $ps->bindParam(':rol', $usuario->getRol());
            $ps->bindParam(':est', $usuario->getEstado());
            $ps->bindParam(':fec', $usuario->getFecharegistro());
            $ps->bindParam(':idusu', $usuario->getIdusuario());
            $ps->execute();
        }

        public function buscar($idusu){
            $sql = 'select * from usuarios where idusuario = :idusu';
            $ps = $this->db->prepare($sql);
            $ps->bindParam(':idusu', $idusu);
            $ps->execute();

            $fila = $ps->fetch();

            if (!$fila) {
                return null;
            }
            $u = new Usuarios();
            $u->setIdusuario($fila[0]);
            $u->setNombre($fila[1]);
            $u->setApellido($fila[2]);
            $u->setCorreo($fila[3]);
            $u->setClave($fila[4]);
            $u->setRol($fila[5]);
            $u->setEstado($fila[6]);
            $u->setFecharegistro($fila[7]);
            return $u;
        }

        public function login($correo, $clave){
            $sql = "select idusuario, nombre, rol, estado from usuarios where correo=:correo and clave=:clave and estado='activo'";
            try {
                $ps = $this->db->prepare($sql);
                $ps->bindParam(':correo', $correo);
                $ps->bindParam(':clave', $clave);
                $ps->execute();
                $usuario = $ps->fetch();
                return $usuario;
            } catch (PDOException $e) {
                error_log("Error de login en Base de Datos:".$e->getMessage());
                return false;
            }
        }
    }
?>