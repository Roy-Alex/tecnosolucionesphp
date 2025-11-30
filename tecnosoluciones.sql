CREATE DATABASE tecnosoluciones;

CREATE TYPE rol_usuario AS ENUM ('administrador', 'empleado');
CREATE TYPE estado_usuario AS ENUM ('activo', 'inactivo');
CREATE TYPE estado_proyecto AS ENUM ('pendiente', 'progreso', 'finalizado');
CREATE TYPE estado_tarea AS ENUM ('pendiente', 'progreso', 'finalizado');

CREATE TABLE usuarios(
    idusuario SERIAL PRIMARY KEY,
    nombre VARCHAR(60),
    apellido VARCHAR(70),
    correo VARCHAR(150) UNIQUE,
    clave VARCHAR(255),
    rol rol_usuario,
    estado estado_usuario DEFAULT 'activo',
    fecharegistro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clientes(
    idcliente SERIAL PRIMARY KEY,
    nombre VARCHAR(60),
    apellido VARCHAR(70),
    dni VARCHAR(8),
    telefono VARCHAR(15),
    correo VARCHAR(150),
    direccion VARCHAR(200),
    fecharegistro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE proyectos(
    idproyecto SERIAL PRIMARY KEY,
    idcliente INT,
    nombre VARCHAR(150),
    descripcion TEXT,
    fechainicio DATE,
    fechafin DATE,
    estado estado_proyecto DEFAULT 'pendiente',
    presupuesto DECIMAL(10,2),
    idusuario INT,
    FOREIGN KEY (idcliente) REFERENCES clientes(idcliente),
    FOREIGN KEY (idusuario) REFERENCES usuarios(idusuario)
);

CREATE TABLE tareas(
    idtarea SERIAL PRIMARY KEY,
    idproyecto INT,
    titulo VARCHAR(150),
    descripcion TEXT,
    fechainicio DATE,
    fechafin DATE,
    estado estado_tarea DEFAULT 'pendiente',
    idusuario INT,
    FOREIGN KEY (idproyecto) REFERENCES proyectos(idproyecto),
    FOREIGN KEY (idusuario) REFERENCES usuarios(idusuario)
);


insert into usuarios(nombre, apellido, correo, clave, rol, estado) 
values('admin', 'admin', 'admin@admin.com', '123', 'administrador', 'activo');

select *from usuarios;
