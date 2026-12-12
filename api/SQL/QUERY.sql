
/* ============================================================
   SEED: EMPLEADO DE PRUEBA
   ------------------------------------------------------------ */

INSERT INTO `empleados`
(
    `Cedula`,
    `Nombres`,
    `FechaNacimiento`,
    `Cargo`
)
VALUES
(
    1234567890,
    'Juan Pérez Gómez',
    '1990-05-15',
    'Administrador'
);


/* ============================================================
   SEED: USUARIO DE PRUEBA
   ------------------------------------------------------------
   ============================================================ */

INSERT INTO `usuarios`
(
    `Usuario`,
    `Password`,
    `Nombre`,
    `idEmpleado`,
    `Rol`,
    `Activo`
)
VALUES
(
    'juan.perez',
    '$2b$12$KHKc9XZeLfq8cxnbg/nkDO5UYLhI4zJ/06XAKEWPiWUCyo9UVwGWa',
    'Juan Pérez Gómez',
    1234567890,
    'Administrador',
    1
);




/* ============================================================
   DATOS DE PRUEBA - HORAS HOMBRE
   ============================================================ */

INSERT INTO `horas_hombre`
(
    `Fecha`,
    `idSupervisor`,
    `idOperario`,
    `idProyecto`,
    `idLabor`,
    `Horas`,
    `Notas`
)
VALUES
(
    '2026-09-09',
    1234567890,
    1234567890,
    3698,
    1001,
    8.00,
    'Registro de prueba'
);

/* ============================================================
   DATOS DE PRUEBA - HORAS MAQUINA
   ============================================================ */

INSERT INTO `horas_maquina`
(
    `Fecha`,
    `idSupervisor`,
    `idMaquinaria`,
    `idProyecto`,
    `Horas`,
    `Notas`
)
VALUES
(
    '2026-09-09 08:00:00',
    1234567890,
    50001,
    3698,
    6.50,
    'Registro de prueba'
);

/* ============================================================
   CONSULTA DE VERIFICACIÓN - USUARIO
   ============================================================ */

SELECT
    e.Cedula,
    e.Nombres,
    e.Cargo,
    u.idUsuario,
    u.Usuario,
    u.Rol,
    u.Activo
FROM `empleados` e
LEFT JOIN `usuarios` u
    ON u.idEmpleado = e.Cedula
WHERE e.Cedula = 1234567890;

/* ============================================================
   CONSULTA DE VERIFICACIÓN - HORAS HOMBRE
   ============================================================ */

SELECT
    hh.idHorasHombre,
    DATE_FORMAT(hh.Fecha, '%d/%m/%Y') AS Fecha,
    sup.Nombres AS Supervisor,
    ope.Nombres AS Operario,
    p.Codigo AS CodigoProyecto,
    p.Descripcion AS Proyecto,
    l.CodigoLabor,
    l.Descripcion AS Labor,
    hh.Horas,
    hh.Notas
FROM `horas_hombre` hh

INNER JOIN `empleados` sup
    ON sup.Cedula = hh.idSupervisor

INNER JOIN `empleados` ope
    ON ope.Cedula = hh.idOperario

INNER JOIN `proyectos` p
    ON p.idProyecto = hh.idProyecto

INNER JOIN `labores` l
    ON l.idLabor = hh.idLabor

ORDER BY hh.Fecha DESC, hh.idHorasHombre DESC;


/* ============================================================
   CONSULTA DE VERIFICACIÓN - HORAS MAQUINA
   ============================================================ */

SELECT
    hm.idHorasMaquina,
    DATE_FORMAT(
        hm.Fecha,
        '%d/%m/%Y %H:%i:%s'
    ) AS Fecha,
    hm.idSupervisor AS CedulaSupervisor,
    COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,
    m.idMaquinaria AS CodigoMaquinaria,
    m.Descripcion AS Maquina,
    p.idProyecto AS CodigoProyecto,
    p.Codigo AS Proyecto,
    hm.Horas,
    hm.Notas
FROM `horas_maquina` hm
LEFT JOIN `empleados` sup
    ON sup.Cedula = hm.idSupervisor
LEFT JOIN `usuarios` supUsuario
    ON sup.Cedula IS NULL
    AND supUsuario.idEmpleado = hm.idSupervisor
INNER JOIN `maquinaria` m
    ON m.idMaquinaria = hm.idMaquinaria
INNER JOIN `proyectos` p
    ON p.idProyecto = hm.idProyecto
ORDER BY hm.Fecha DESC, hm.idHorasMaquina DESC;