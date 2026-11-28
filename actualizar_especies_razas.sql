
USE veterinaria;
SET NAMES utf8mb4;

-- 1. tablas nuevas
CREATE TABLE IF NOT EXISTS especies (
  id_especie INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS razas (
  id_raza INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(40) NOT NULL,
  id_especie INT NOT NULL,
  UNIQUE (nombre, id_especie),
  FOREIGN KEY (id_especie) REFERENCES especies(id_especie)
);

-- 2. catalogo
INSERT IGNORE INTO especies (nombre) VALUES ('Perro'), ('Gato'), ('Ave'), ('Conejo'), ('Otro');

INSERT IGNORE INTO razas (nombre, id_especie)
SELECT r.nombre, e.id_especie FROM (
  SELECT 'Perro' AS especie, 'Labrador' AS nombre UNION ALL SELECT 'Perro','Chihuahua' UNION ALL SELECT 'Perro','Pug'
  UNION ALL SELECT 'Perro','Pastor Aleman' UNION ALL SELECT 'Perro','Bulldog' UNION ALL SELECT 'Perro','Golden Retriever'
  UNION ALL SELECT 'Perro','Poodle' UNION ALL SELECT 'Perro','Husky Siberiano' UNION ALL SELECT 'Perro','Beagle'
  UNION ALL SELECT 'Perro','Mestizo' UNION ALL SELECT 'Perro','Otro'
  UNION ALL SELECT 'Gato','Siames' UNION ALL SELECT 'Gato','Persa' UNION ALL SELECT 'Gato','Angora'
  UNION ALL SELECT 'Gato','Bengali' UNION ALL SELECT 'Gato','Maine Coon' UNION ALL SELECT 'Gato','Esfinge'
  UNION ALL SELECT 'Gato','Mestizo' UNION ALL SELECT 'Gato','Otro'
  UNION ALL SELECT 'Ave','Perico' UNION ALL SELECT 'Ave','Canario' UNION ALL SELECT 'Ave','Loro'
  UNION ALL SELECT 'Ave','Cacatua' UNION ALL SELECT 'Ave','Ninfa' UNION ALL SELECT 'Ave','Otro'
  UNION ALL SELECT 'Conejo','Enano' UNION ALL SELECT 'Conejo','Angora' UNION ALL SELECT 'Conejo','Cabeza de Leon'
  UNION ALL SELECT 'Conejo','Belier' UNION ALL SELECT 'Conejo','Otro'
  UNION ALL SELECT 'Otro','Hamster' UNION ALL SELECT 'Otro','Tortuga' UNION ALL SELECT 'Otro','Huron'
  UNION ALL SELECT 'Otro','Iguana' UNION ALL SELECT 'Otro','Otro'
) r INNER JOIN especies e ON e.nombre = r.especie;

-- 3. si alguna mascota tiene una especie o raza que no esta en el catalogo, se agrega
INSERT IGNORE INTO especies (nombre) SELECT DISTINCT especie FROM mascotas;
INSERT IGNORE INTO razas (nombre, id_especie)
SELECT DISTINCT m.raza, e.id_especie FROM mascotas m INNER JOIN especies e ON e.nombre = m.especie;

-- 4. nueva columna id_raza y se llena con la raza que ya tenia cada mascota
ALTER TABLE mascotas ADD COLUMN id_raza INT NULL AFTER nombre;

UPDATE mascotas m
INNER JOIN especies e ON e.nombre = m.especie
INNER JOIN razas r ON r.nombre = m.raza AND r.id_especie = e.id_especie
SET m.id_raza = r.id_raza;

ALTER TABLE mascotas MODIFY id_raza INT NOT NULL;
ALTER TABLE mascotas ADD FOREIGN KEY (id_raza) REFERENCES razas(id_raza);

-- 5. ya no se ocupan las columnas de texto
ALTER TABLE mascotas DROP COLUMN especie, DROP COLUMN raza;

-- comprobacion
SELECT m.id_mascota, m.nombre, e.nombre AS especie, r.nombre AS raza
FROM mascotas m
INNER JOIN razas r ON m.id_raza = r.id_raza
INNER JOIN especies e ON r.id_especie = e.id_especie
ORDER BY m.id_mascota;
