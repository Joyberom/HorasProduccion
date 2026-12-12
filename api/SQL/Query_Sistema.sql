
USE HorasProduccion;
select * from horas_hombre;


/*Lista de Empleados*/ 

select cedula , nombres from empleados ORDER BY nombres ASC;

/*Supervisores todos , por Nombre , por cedula*/

select idEmpleado, Nombre from usuarios WHERE Rol ="Supervisor" ORDER BY Nombre ASC;
select Cedula FROM empleados WHERE Nombres = "LARA SAMBONI CRISTIAN CAMILO";
select cedula , nombres, Cargo, FechaNacimiento from empleados WHERE Cedula = 1012442635;

/* Informacion de supervisor */

SELECT 
    i.Cedula,
    i.nombres,
    u.rol,
    i.cargo
FROM empleados AS i
INNER JOIN usuarios AS u 
    ON i.Cedula = u.idEmpleado
WHERE u.idEmpleado = 1012442635 ;

/*LABORES*/
SELECT CodigoLabor, Codigoylabor FROM labores ORDER BY CodigoLabor ASC;

select codigolabor from labores where Codigoylabor = '29011 - HD/PLANTA CABEZAS BOMBEO';

select  codigolabor , codigoylabor from labores where codigolabor = 29011;

/* MAQUINARIA*/

SELECT idMaquinaria, Maquinaria FROM maquinaria ORDER BY idMaquinaria ASC;
SELECT idmaquinaria FROM maquinaria where maquinaria = '50038 EQUIPO SOLD.AUTOMATI/M/QUERA';

select idmaquinaria  , Maquinaria from maquinaria where idmaquinaria = 50038;

/* PROYECTOS*/
SELECT Codigo, Descripcion FROM proyectos  where Estado = 'Activo' ORDER BY Codigo ASC;

select codigo , Estado, Fechainicio,FechaFinalizacion from proyectos where descripcion = 'Tanque de alta Termosifon 42 Con estampe';

select codigo , descripcion , Estado,Fechainicio, FechaFinalizacion from proyectos where codigo = 4504;