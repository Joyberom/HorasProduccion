/* ============================================================
   BASE DE DATOS
   ============================================================ */

CREATE DATABASE IF NOT EXISTS `HorasProduccion`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `HorasProduccion`;


/* ============================================================
   MAQUINARIA
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS `maquinaria` (
    `idMaquinaria` INT NOT NULL,
    `Descripcion` VARCHAR(255) NOT NULL,
    `Maquinaria` VARCHAR(250) NOT NULL,
    `fecha_registro` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`idMaquinaria`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

/* ============================================================
   PROYECTOS
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS `proyectos` (
    `Codigo` VARCHAR(20) NOT NULL,
    `Descripcion` VARCHAR(255) NOT NULL,
    `Fechainicio` DATE NULL,
    `FechaFinalizacion` DATE NULL,
     Estado varchar(50) NOT NULL DEFAULT 'Activo',
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`Codigo`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

alter table proyectos
add column OrdenFabricacion varchar(20) null after FechaFinalizacion;

describe proyectos;

/* ============================================================
   LABORES
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS `labores` (
    `CodigoLabor` INT NOT NULL,
    `Descripcion` VARCHAR(255) NOT NULL,
    `Codigoylabor` VARCHAR(255) NOT NULL,
    `fecha_registro` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`CodigoLabor`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


/* ============================================================
   EMPLEADOS
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS empleados (
    Cedula INT NOT NULL,
    Nombres VARCHAR(200) NOT NULL,
    FechaNacimiento DATE NULL,
    Cargo VARCHAR(150) NULL,
    Estado varchar(50) NOT NULL DEFAULT 'Activo',
    Nomina varchar(50) NOT NULL DEFAULT 'Planta',
    Area varchar(50) NOT NULL DEFAULT 'Produccion',

    fecha_registro TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,
    ultima_actualizacion TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (Cedula)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


ALTER TABLE empleados
ADD COLUMN FechaIngreso DATE NOT NULL DEFAULT '2026-01-01',
ADD COLUMN FechaRetiro DATE NULL DEFAULT NULL;


/*Agregar en VPS*/




/* ============================================================
   USUARIOS
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS usuarios (
  idUsuario int(11) NOT NULL AUTO_INCREMENT,
  Usuario varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  Password varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  Nombre varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  idEmpleado int(11) DEFAULT NULL,
  Rol varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Usuario',
  Imagen varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  Activo tinyint(1) NOT NULL DEFAULT '1',
  Fecha_F1 date DEFAULT NULL,
  Fecha_F2 date DEFAULT NULL,
  fecha_registro timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultima_actualizacion timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (idUsuario)
) ENGINE=InnoDB
  AUTO_INCREMENT=30
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;



/* ============================================================
   CARGOS
   ============================================================ */

CREATE TABLE IF NOT EXISTS `cargos` (
    `IdCargo` INT NOT NULL AUTO_INCREMENT,
    `NombreCargo` VARCHAR(200) NOT NULL,
    `Descripcion` TEXT NULL,
    `Estado` VARCHAR(50) NULL DEFAULT 'Activo',
    `fecha_creacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`IdCargo`),
    UNIQUE KEY `uk_nombre_cargo` (`NombreCargo`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

/* ============================================================
   HORAS HOMBRE
   ------------------------------------------------------------
   ============================================================ */
CREATE TABLE IF NOT EXISTS `horas_hombre` (
    `idHorasHombre` INT NOT NULL AUTO_INCREMENT,
    `Fecha` DATE NOT NULL,
    `idSupervisor` INT NOT NULL,
    `idOperario` INT NOT NULL,
    `idProyecto` VARCHAR(20) NOT NULL,
    `idLabor` INT NOT NULL,
    `tarea` TEXT NOT NULL,
    `Horas` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `Notas` TEXT NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`idHorasHombre`),
    CONSTRAINT `fk_hh_supervisor`
        FOREIGN KEY (`idSupervisor`) REFERENCES `empleados` (`Cedula`),
    CONSTRAINT `fk_hh_operario`
        FOREIGN KEY (`idOperario`) REFERENCES `empleados` (`Cedula`),
    CONSTRAINT `fk_hh_proyecto`
        FOREIGN KEY (`idProyecto`) REFERENCES `proyectos` (`Codigo`),
    CONSTRAINT `fk_hh_labor`
        FOREIGN KEY (`idLabor`) REFERENCES `labores` (`CodigoLabor`),

    INDEX `idx_hh_fecha` (`Fecha`),
    INDEX `idx_hh_supervisor` (`idSupervisor`),
    INDEX `idx_hh_operario` (`idOperario`),
    INDEX `idx_hh_proyecto` (`idProyecto`),
    INDEX `idx_hh_labor` (`idLabor`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;



ALTER TABLE horas_hombre
DROP FOREIGN KEY fk_hh_supervisor;

ALTER TABLE `horas_hombre`
    MODIFY COLUMN `Horas` DECIMAL(5,2) NOT NULL DEFAULT 0.00;


ALTER TABLE `horas_hombre`
ADD COLUMN `Origen` TEXT NULL AFTER Notas;


CREATE TABLE IF NOT EXISTS `horarios_laborales` (
    `DiaSemana` TINYINT NOT NULL,
    `Entrada` TIME NOT NULL,
    `Salida` TIME NOT NULL,
    `AlmuerzoMinutos` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (`DiaSemana`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `horarios_laborales` (`DiaSemana`, `Entrada`, `Salida`, `AlmuerzoMinutos`)
VALUES
    (1, '07:30:00', '15:30:00', 30),
    (2, '07:30:00', '16:30:00', 30),
    (3, '07:30:00', '16:30:00', 30),
    (4, '07:30:00', '17:00:00', 30),
    (5, '07:30:00', '16:30:00', 30);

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

CREATE TABLE IF NOT EXISTS `catalogo_novedades` (
    `IdNovedad` INT NOT NULL AUTO_INCREMENT,
    `Tipo` VARCHAR(100) NOT NULL,
    `Descripcion` TEXT NOT NULL,
    `rango` VARCHAR(2) NULL DEFAULT 'NO',
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`IdNovedad`),
    UNIQUE KEY `uk_catalogo_novedades_tipo` (`Tipo`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `catalogo_novedades`
MODIFY COLUMN `rango` VARCHAR(50) NULL DEFAULT 'NO';

ALTER TABLE `catalogo_novedades`
ADD COLUMN `categoria` VARCHAR(50) NULL AFTER `IdNovedad`;

alter TABLE `catalogo_novedades`
ADD COLUMN `Masivo` VARCHAR(50) NULL DEFAULT 'NO' AFTER `rango`;


describe catalogo_novedades;


CREATE TABLE IF NOT EXISTS `novedades_personal` (
    `idRegistroNovedad` INT NOT NULL AUTO_INCREMENT,
    `idOperario` INT NOT NULL,
    `IdNovedad` INT NOT NULL,
    `fecha_novedad` DATE NOT NULL,
    `HorasPorDia` DECIMAL(5,2) NULL,
    `Notas` TEXT NULL,
    `idSupervisor` INT NULL,
    `supervisor` VARCHAR(50) NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`idRegistroNovedad`),
    CONSTRAINT `fk_novedades_personal_operario`
        FOREIGN KEY (`idOperario`) REFERENCES `empleados` (`Cedula`),
    CONSTRAINT `fk_novedades_personal_catalogo`
        FOREIGN KEY (`IdNovedad`) REFERENCES `catalogo_novedades` (`IdNovedad`),
    INDEX `idx_novedades_personal_fecha` (`idOperario`, `fecha_novedad`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `novedades_personal`
    MODIFY COLUMN `idSupervisor` INT NULL AFTER `Notas`;

ALTER TABLE `novedades_personal`
    ADD COLUMN `supervisor` VARCHAR(50) NULL AFTER `idSupervisor`;
/* ============================================================
   HORAS MAQUINA
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE `horas_maquina` (
    `idHorasMaquina` INT NOT NULL AUTO_INCREMENT,
    `Fecha` DATETIME NOT NULL,
    `idSupervisor` INT NOT NULL,
    `idMaquinaria` INT NOT NULL,
    `idProyecto` VARCHAR(20) NOT NULL,
    `Horas` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `Notas` TEXT NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`idHorasMaquina`),

    CONSTRAINT `fk_hm_maquinaria`
        FOREIGN KEY (`idMaquinaria`)
        REFERENCES `maquinaria` (`idMaquinaria`),

    CONSTRAINT `fk_hm_proyecto`
        FOREIGN KEY (`idProyecto`)
        REFERENCES `proyectos` (`Codigo`),

    INDEX `idx_hm_fecha` (`Fecha`),
    INDEX `idx_hm_supervisor` (`idSupervisor`),
    INDEX `idx_hm_maquinaria` (`idMaquinaria`),
    INDEX `idx_hm_proyecto` (`idProyecto`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `horas_maquina`
    MODIFY COLUMN `Horas` DECIMAL(5,2) NOT NULL DEFAULT 0.00;

/* ============================================================
   REFRESH TOKENS
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS `refresh_tokens` (
  `jti` char(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `idUsuario` int(11) NOT NULL,
  `expires_at` datetime NOT NULL,
  `revoked_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`jti`),
  UNIQUE KEY `uq_refresh_token_hash` (`token_hash`),
  KEY `idx_refresh_user` (`idUsuario`),
  KEY `idx_refresh_expiry` (`expires_at`),
  CONSTRAINT `fk_refresh_tokens_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;




/* ============================================================
   CATALOGO ACTIVIDADES
   ------------------------------------------------------------
   ============================================================ */

CREATE TABLE IF NOT EXISTS `catalogo_actividades` (
    `IdActividad` INT NOT NULL AUTO_INCREMENT,
    `Actividad` VARCHAR(150) NOT NULL,
    `Descripcion` TEXT NOT NULL,
    `Activo` VARCHAR(50) NULL DEFAULT 'si',
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`IdActividad`),
    UNIQUE KEY `uk_catalogo_actividades_actividad` (`Actividad`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


/* ============================================================
  HORAS INSPECTOR ASME
   ------------------------------------------------------------
   ============================================================ */
CREATE TABLE IF NOT EXISTS `inspector` (
    `Cedula` INT NOT NULL,
    `Nombre` VARCHAR(100) NOT NULL,
    `Estado` VARCHAR(50) NOT NULL DEFAULT 'Activo',
    `Notas` TEXT NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`Cedula`),
    INDEX `idx_inspector_nombre` (`Nombre`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `actividades_inspector` (
    `Actividad` INT NOT NULL AUTO_INCREMENT,
    `Descripcion` TEXT NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`Actividad`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `actividades_inspector`
ADD COLUMN `area` VARCHAR(50) NOT NULL DEFAULT 'Produccion' AFTER `Actividad` ;


CREATE TABLE IF NOT EXISTS `horas_inspector_asme` (
    `idHorasInspector` INT NOT NULL AUTO_INCREMENT,
    `Fecha` DATE NOT NULL,
    `CedulaInspector` INT NOT NULL,
    `idProyecto` VARCHAR(20) NOT NULL,
    `Actividad` INT NOT NULL,
    `Horas` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `Notas` TEXT NULL,
    `fecha_registro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ultima_actualizacion` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`idHorasInspector`),
    INDEX `idx_hi_fecha` (`Fecha`),
    INDEX `idx_hi_proyecto` (`idProyecto`),
    INDEX `idx_hi_cedula_inspector` (`CedulaInspector`),
    INDEX `idx_hi_actividad` (`Actividad`),
    CONSTRAINT `fk_hi_inspector`
        FOREIGN KEY (`CedulaInspector`)
        REFERENCES `inspector` (`Cedula`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `fk_hi_proyecto`
        FOREIGN KEY (`idProyecto`)
        REFERENCES `proyectos` (`Codigo`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT `fk_hi_actividad`
        FOREIGN KEY (`Actividad`)
        REFERENCES `actividades_inspector` (`Actividad`)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS `fotos_horas_inspector_asme` (
    `idFoto` INT NOT NULL AUTO_INCREMENT,
    `idHorasInspector` INT NOT NULL,
    `RutaArchivo` VARCHAR(500) NOT NULL,
    `NombreOriginal` VARCHAR(255) NULL,
    `TipoMime` VARCHAR(100) NOT NULL,
    `TamanoBytes` BIGINT UNSIGNED NOT NULL,
    `fecha_registro` TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`idFoto`),

    INDEX `idx_foto_horas_inspector` (`idHorasInspector`),

    CONSTRAINT `fk_foto_horas_inspector`
        FOREIGN KEY (`idHorasInspector`)
        REFERENCES `horas_inspector_asme` (`idHorasInspector`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;