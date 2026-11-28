-- base de datos de la veterinaria
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS veterinaria CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE veterinaria;

CREATE TABLE roles (
  id_rol INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(30) NOT NULL UNIQUE,
  descripcion VARCHAR(100)
);

CREATE TABLE empleados (
  id_empleado INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(40) NOT NULL,
  apellido_paterno VARCHAR(40) NOT NULL,
  apellido_materno VARCHAR(40) NOT NULL,
  telefono VARCHAR(10) NOT NULL,
  correo VARCHAR(60) NOT NULL,
  cedula VARCHAR(20),
  id_rol INT NOT NULL,
  FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre_usuario VARCHAR(30) NOT NULL UNIQUE,
  contrasena VARCHAR(50) NOT NULL,
  estatus VARCHAR(10) NOT NULL,
  id_rol INT NOT NULL,
  FOREIGN KEY (id_rol) REFERENCES roles(id_rol)
);

CREATE TABLE clientes (
  id_cliente INT AUTO_INCREMENT PRIMARY KEY,
  nombres VARCHAR(40) NOT NULL,
  apellido_paterno VARCHAR(40) NOT NULL,
  apellido_materno VARCHAR(40) NOT NULL,
  telefono VARCHAR(10) NOT NULL,
  movil VARCHAR(10) NOT NULL,
  correo VARCHAR(60) NOT NULL,
  domicilio VARCHAR(100) NOT NULL
);

-- catalogo de especies (Perro, Gato, ...)
CREATE TABLE especies (
  id_especie INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(20) NOT NULL UNIQUE
);

-- catalogo de razas, cada raza pertenece a una especie
CREATE TABLE razas (
  id_raza INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(40) NOT NULL,
  id_especie INT NOT NULL,
  UNIQUE (nombre, id_especie),
  FOREIGN KEY (id_especie) REFERENCES especies(id_especie)
);

-- la mascota guarda su raza (y por la raza se sabe la especie)
CREATE TABLE mascotas (
  id_mascota INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(40) NOT NULL,
  id_raza INT NOT NULL,
  talla VARCHAR(20) NOT NULL,
  sexo VARCHAR(10) NOT NULL,
  fecha_nacimiento DATE NOT NULL,
  peso DECIMAL(6,2) NOT NULL,
  foto VARCHAR(100),
  id_cliente INT NOT NULL,
  FOREIGN KEY (id_raza) REFERENCES razas(id_raza),
  FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente) ON DELETE CASCADE
);

CREATE TABLE servicios (
  id_servicio INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  descripcion VARCHAR(200) NOT NULL,
  costo DECIMAL(8,2) NOT NULL
);

-- datos de prueba
INSERT INTO roles (nombre, descripcion) VALUES
('administrador', 'Maneja empleados y servicios'),
('recepcion', 'Maneja clientes y mascotas'),
('veterinario', 'Atiende a las mascotas');

INSERT INTO usuarios (nombre_usuario, contrasena, estatus, id_rol) VALUES
('admin', '1234', 'activo', 1),
('recepcion', '1234', 'activo', 2);

INSERT INTO servicios (nombre, descripcion, costo) VALUES
('Consulta general', 'Revision general de la mascota', 250.00),
('Vacuna', 'Aplicacion de vacuna', 300.00),
('Baño', 'Baño y secado', 180.00);

-- catalogo de especies y razas
INSERT INTO especies (nombre) VALUES ('Perro'), ('Gato'), ('Ave'), ('Conejo'), ('Otro');

INSERT INTO razas (nombre, id_especie) VALUES
('Labrador', 1), ('Chihuahua', 1), ('Pug', 1), ('Pastor Aleman', 1), ('Bulldog', 1),
('Golden Retriever', 1), ('Poodle', 1), ('Husky Siberiano', 1), ('Beagle', 1), ('Mestizo', 1), ('Otro', 1),
('Siames', 2), ('Persa', 2), ('Angora', 2), ('Bengali', 2), ('Maine Coon', 2), ('Esfinge', 2), ('Mestizo', 2), ('Otro', 2),
('Perico', 3), ('Canario', 3), ('Loro', 3), ('Cacatua', 3), ('Ninfa', 3), ('Otro', 3),
('Enano', 4), ('Angora', 4), ('Cabeza de Leon', 4), ('Belier', 4), ('Otro', 4),
('Hamster', 5), ('Tortuga', 5), ('Huron', 5), ('Iguana', 5), ('Otro', 5);
