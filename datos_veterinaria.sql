-- ============================================================
--  Clinica Veterinaria Captdog
--  Script para agregar: CLIENTES, MASCOTAS y EMPLEADOS
--  Las mascotas se enlazan solas con su dueño buscando el
--  correo del cliente, y los empleados con su rol buscando
--  el nombre del rol. No necesitas saber ningun ID.
-- ============================================================

USE veterinaria;
SET NAMES utf8mb4;

-- ============================================================
-- 1. CLIENTES
-- ============================================================
INSERT INTO clientes (nombres, apellido_paterno, apellido_materno, telefono, movil, correo, domicilio) VALUES
('María Elena','García','López','5512345678','5598765432','maria.garcia@mail.com','Av. Reforma 123, Col. Centro, CDMX'),
('José Luis','Ramírez','Soto','5523456789','5587654321','jose.luis.ramirez@mail.com','Calle Hidalgo 45, Col. Juárez, CDMX'),
('Laura','Méndez','Cruz','5534567890','5576543210','laura.mendez@mail.com','Av. Insurgentes 780, Col. Del Valle, CDMX'),
('Carlos','Hernández','Vega','5545678901','5565432109','carlos.hernandez@mail.com','Calle Morelos 12, Col. Centro, Naucalpan'),
('Sofía','De la Cruz','Rivera','5556789012','5554321098','sofia.delacruz@mail.com','Av. Universidad 210, Col. Coyoacán, CDMX'),
('Miguel Ángel','Torres','Nuñez','5567890123','5543210987','miguel.angel.torres@mail.com','Calle 5 de Mayo 88, Col. San Ángel, CDMX'),
('Verónica','Salas','Ochoa','5578901234','5532109876','veronica.salis@mail.com','Av. Constituyentes 1450, Col. Lomas, CDMX'),
('Juan Pablo','Morales','Ríos','5589012345','5521098765','juan.pablo.morales@mail.com','Calle Allende 307, Col. Las Lomas, Tlalnepantla');


-- ============================================================
-- 2. EMPLEADOS
-- ============================================================
INSERT INTO empleados (nombre, apellido_paterno, apellido_materno, telefono, correo, cedula, id_rol) VALUES
('Ana Sofía','Martínez','Ruiz','5522233344','ana.martinez@captdog.com','VO-123456',(SELECT id_rol FROM roles WHERE nombre='veterinario')),
('Pedro','Solís','Barrera','5533344455','pedro.solis@captdog.com','VO-234567',(SELECT id_rol FROM roles WHERE nombre='veterinario')),
('Lucía','Romero','Aguilar','5544455566','lucia.romero@captdog.com','',(SELECT id_rol FROM roles WHERE nombre='recepcion')),
('Daniel','Vargas','Molina','5555566677','daniel.vargas@captdog.com','',(SELECT id_rol FROM roles WHERE nombre='recepcion')),
('Paula','Ibarra','Cervantes','5566677788','paula.ibarra@captdog.com','',(SELECT id_rol FROM roles WHERE nombre='administrador')),
('Rubén','Castañeda','Figueroa','5577788899','ruben.castaneda@captdog.com','VO-345678',(SELECT id_rol FROM roles WHERE nombre='veterinario')),
('Karla','Ordaz','Bravo','5588899900','karla.ordaz@captdog.com','',(SELECT id_rol FROM roles WHERE nombre='recepcion')),
('Jorge','Enríquez','Paredes','5599900011','jorge.enriquez@captdog.com','',(SELECT id_rol FROM roles WHERE nombre='administrador'));


-- ============================================================
-- 3. MASCOTAS
-- ============================================================
INSERT INTO mascotas (nombre, id_raza, talla, sexo, fecha_nacimiento, peso, foto, id_cliente) VALUES
('Max',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Labrador'),'Grande','Macho','2021-03-15',28.50,'',(SELECT id_cliente FROM clientes WHERE correo='maria.garcia@mail.com')),
('Luna',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Gato' AND r.nombre='Mestizo'),'Chica','Hembra','2022-07-02',3.80,'',(SELECT id_cliente FROM clientes WHERE correo='maria.garcia@mail.com')),
('Rocky',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Otro'),'Mediana','Macho','2020-11-20',22.10,'',(SELECT id_cliente FROM clientes WHERE correo='jose.luis.ramirez@mail.com')),
('Nala',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Gato' AND r.nombre='Siames'),'Mediana','Hembra','2019-05-08',4.25,'',(SELECT id_cliente FROM clientes WHERE correo='jose.luis.ramirez@mail.com')),
('Toby',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Beagle'),'Mediana','Macho','2023-01-12',11.40,'',(SELECT id_cliente FROM clientes WHERE correo='laura.mendez@mail.com')),
('Kira',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Pastor Aleman'),'Grande','Hembra','2018-09-30',31.00,'',(SELECT id_cliente FROM clientes WHERE correo='carlos.hernandez@mail.com')),
('Simba',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Gato' AND r.nombre='Maine Coon'),'Grande','Macho','2021-12-25',7.60,'',(SELECT id_cliente FROM clientes WHERE correo='carlos.hernandez@mail.com')),
('Coco',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Chihuahua'),'Chica','Macho','2024-02-14',2.30,'',(SELECT id_cliente FROM clientes WHERE correo='sofia.delacruz@mail.com')),
('Dama',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Poodle'),'Chica','Hembra','2022-04-03',5.15,'',(SELECT id_cliente FROM clientes WHERE correo='sofia.delacruz@mail.com')),
('Miel',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Conejo' AND r.nombre='Cabeza de Leon'),'Chica','Hembra','2023-08-19',1.65,'',(SELECT id_cliente FROM clientes WHERE correo='miguel.angel.torres@mail.com')),
('Frida',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Ave' AND r.nombre='Ninfa'),'Chica','Hembra','2023-03-07',0.09,'',(SELECT id_cliente FROM clientes WHERE correo='miguel.angel.torres@mail.com')),
('Sombra',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Gato' AND r.nombre='Mestizo'),'Mediana','Macho','2020-06-21',5.90,'',(SELECT id_cliente FROM clientes WHERE correo='veronica.salis@mail.com')),
('Pepa',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Otro'),'Grande','Hembra','2019-10-11',24.75,'',(SELECT id_cliente FROM clientes WHERE correo='juan.pablo.morales@mail.com')),
('Lolo',(SELECT r.id_raza FROM razas r INNER JOIN especies e ON r.id_especie = e.id_especie WHERE e.nombre='Perro' AND r.nombre='Bulldog'),'Mediana','Macho','2024-05-30',9.80,'',(SELECT id_cliente FROM clientes WHERE correo='juan.pablo.morales@mail.com'));


-- ============================================================
-- 4. COMPROBACIÓN (opcional)
-- ============================================================
SELECT
  (SELECT COUNT(*) FROM clientes)  AS total_clientes,
  (SELECT COUNT(*) FROM empleados) AS total_empleados,
  (SELECT COUNT(*) FROM mascotas)  AS total_mascotas;

SELECT m.nombre AS mascota, e.nombre AS especie, r.nombre AS raza,
       c.nombres AS dueno, c.apellido_paterno, c.telefono
FROM mascotas m
INNER JOIN razas r ON m.id_raza = r.id_raza
INNER JOIN especies e ON r.id_especie = e.id_especie
INNER JOIN clientes c ON m.id_cliente = c.id_cliente
ORDER BY m.id_mascota;

SELECT e.nombre, e.apellido_paterno, e.correo, r.nombre AS rol
FROM empleados e
INNER JOIN roles r ON e.id_rol = r.id_rol
ORDER BY e.id_empleado;
