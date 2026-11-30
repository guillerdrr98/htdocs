CREATE DATABASE IF NOT EXISTS AGENDA;

USE AGENDA;

CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    max_lote INT NOT NULL DEFAULT 5,
    num_emojis INT NOT NULL DEFAULT 6,
    max_contactos INT NOT NULL DEFAULT 50,
    CONSTRAINT chk_config_max_lote CHECK (max_lote BETWEEN 3 AND 8),
    CONSTRAINT chk_config_num_emojis CHECK (num_emojis BETWEEN 4 AND 10),
    CONSTRAINT chk_config_max_contactos CHECK (max_contactos BETWEEN 10 AND 100)
);

CREATE TABLE IF NOT EXISTS usuarios (
    codigo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol INT NOT NULL DEFAULT 0,
    CONSTRAINT chk_usuarios_rol CHECK (rol IN (0, 1))
);

CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigousu INT NOT NULL,
    nombre VARCHAR(30) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    telefono VARCHAR(9) NOT NULL,
    email VARCHAR(80) NOT NULL,
    emoji VARCHAR(20) NOT NULL DEFAULT 'emoji1',
    fecha_alta DATE NOT NULL DEFAULT (CURRENT_DATE),
    CONSTRAINT fk_contactos_usuario
        FOREIGN KEY (codigousu) REFERENCES usuarios(codigo)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

INSERT INTO configuracion (id, max_lote, num_emojis, max_contactos)
VALUES (1, 5, 6, 30);

-- Contraseña admin: admin123
INSERT INTO usuarios (nombre, clave, rol)
VALUES ('admin', '$argon2id$v=19$m=65536,t=4,p=1$TDQxeTBxRjFtRTI3SkNKTw$mEOQTVo+ygIa51TsGFiyrxe/JUiRTIKVoivWRtEW6W4', 1);

-- Contraseña prueba: prueba123
INSERT INTO usuarios (nombre, clave, rol)
VALUES ('prueba', '$argon2id$v=19$m=65536,t=4,p=1$RHVPcHRwY1FnQjg4MExyTA$qTkvoDQl5MjQytIvmZ+vKRxSE75+2A4AAtPyJLcSsP8', 0);

-- Contraseña guillermo: agenda2026
INSERT INTO usuarios (nombre, clave, rol)
VALUES ('guillermo', '$argon2id$v=19$m=65536,t=4,p=1$S0hRUHNxaXVldWVWYW5ORA$NIyfLe93Txr6keJodvYTSY0khfX2aq1ZFX6EaT1Vkpo', 0);
