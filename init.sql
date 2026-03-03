USE gestion_accesos;
USE gestion_accesos;

-- 1. Entidad: tipo_usuario
CREATE TABLE IF NOT EXISTS tipo_usuario (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre_tipo VARCHAR(50) NOT NULL
);

-- 2. Entidad: usuario
CREATE TABLE IF NOT EXISTS usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    id_tipo INT NOT NULL,
    FOREIGN KEY (id_tipo) REFERENCES tipo_usuario(id_tipo) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 3. Entidad: bitacora
CREATE TABLE IF NOT EXISTS bitacora (
    id_registro INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_acceso DATETIME DEFAULT CURRENT_TIMESTAMP,
    direccion_ip VARCHAR(45) NOT NULL,
    exito BOOLEAN NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Inserción de 3 tipos de usuario
INSERT IGNORE INTO tipo_usuario (id_tipo, nombre_tipo) VALUES 
(1, 'Administrador'), 
(2, 'Operador'), 
(3, 'Invitado');

-- Inserción de 2 usuarios de prueba
INSERT IGNORE INTO usuario (id_usuario, nombre_completo, correo, password, id_tipo) VALUES 
(1, 'Juan Perez', 'admin@empresa.com', '123456', 1),
(2, 'Maria Lopez', 'operador@empresa.com', '123456', 2);

-- Inserción de datos de prueba en la bitácora para el dashboard
INSERT IGNORE INTO bitacora (id_registro, id_usuario, fecha_acceso, direccion_ip, exito) VALUES
(1, 1, '2026-03-03 08:30:00', '192.168.1.10', TRUE),
(2, 2, '2026-03-03 09:15:22', '192.168.1.15', FALSE),
(3, 1, '2026-03-03 10:05:45', '192.168.1.10', TRUE),
(4, 2, '2026-03-03 11:30:10', '192.168.1.15', TRUE);
