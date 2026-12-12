
USE horasproduccion;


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



INSERT INTO usuarios ( Usuario, Password,Nombre, idEmpleado, Rol, Activo, Fecha_F1, Fecha_F2) VALUES
	( 'Joyber', '$2y$10$utp24E.5s7mWSwiZRPwvNOqoalmhxPlAVYeYiA3hf5HDqhDuLVr9.', 'Yesid Bernal', 1070947332, 'Desarrollo',  1, NULL, NULL),
	( 'Cromero', '$2y$10$IQ8H0G66xykKHl4r9C0epuWwJjvJZbE.PzoN4Q96V/WrQOZzX5EZK', 'Cristopher Romero', 1073502287, 'Desarrollo', 1, NULL, NULL);


SELECT * FROM usuarios;