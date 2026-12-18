CREATE DATABASE IF NOT EXISTS piedrapapel
  CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci;
USE piedrapapel;

CREATE TABLE jugadores (
  login     VARCHAR(20) NOT NULL PRIMARY KEY,
  clave     VARCHAR(20) NOT NULL,
  nombre    VARCHAR(50) NOT NULL,
  partidas  INT NOT NULL DEFAULT 0,
  ganadas   INT NOT NULL DEFAULT 0,
  empatadas INT NOT NULL DEFAULT 0,
  perdidas  INT NOT NULL DEFAULT 0,
  puntos    INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO jugadores (login, clave, nombre) VALUES
  ('ana',   'ana123',   'Ana García'),
  ('luis',  'luis123',  'Luis Pérez'),
  ('marta', 'marta123', 'Marta Díaz'),
  ('pedro', 'pedro123', 'Pedro Sanz');
