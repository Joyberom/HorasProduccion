
CREATE TABLE IF NOT EXISTS cargos (
    IdCargo INT PRIMARY KEY AUTO_INCREMENT,
    NombreCargo VARCHAR(200) NOT NULL UNIQUE,
    Descripcion TEXT NULL,
    Estado VARCHAR(50) NULL DEFAULT 'Activo',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

INSERT INTO cargos (NombreCargo, Descripcion, Estado)
VALUES
('Soldador', 'Cargo encargado de labores de soldadura.', 'Activo'),
('Armador', 'Cargo encargado de labores de armado y montaje.', 'Activo');


select * from cargos;