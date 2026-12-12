USE `HorasProduccion`;

CREATE TABLE IF NOT EXISTS `festivos` (
    `idFestivo` INT NOT NULL AUTO_INCREMENT,
    `Fecha` DATE NOT NULL,
    `Nombre` VARCHAR(100) NOT NULL,
    `Descripcion` TEXT NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`idFestivo`),
    UNIQUE KEY `uk_festivos_fecha` (`Fecha`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


select * from festivos;

INSERT INTO festivos (Fecha, Nombre, Descripcion)
VALUES
('2026-08-07', 'Batalla de Boyacá', 'Conmemoración de la Batalla de Boyacá'),
('2026-08-17', 'Asunción de la Virgen', 'Celebración de la Asunción de la Virgen María');

insert into festivos (Fecha, Nombre, Descripcion)
values ('2026-10-12', 'Dia de la Raza', 'Conmemoración del Dia de la Raza');