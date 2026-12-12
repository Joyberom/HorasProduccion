<?php

require_once __DIR__ . '/../Conexion.php';

class ModelControlHoras
{
    public function mdlObtenerHorarios(): array
    {
        $stmt = Conexion::conectar()->query("
            SELECT DiaSemana, Entrada, Salida, AlmuerzoMinutos
            FROM horarios_laborales
            ORDER BY DiaSemana
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerFestivos(string $fechaInicio, string $fechaFin): array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT idFestivo, Fecha, Nombre, Descripcion
            FROM festivos
            WHERE Fecha BETWEEN :fechaInicio AND :fechaFin
        ");
        $stmt->execute([
            ':fechaInicio' => $fechaInicio,
            ':fechaFin' => $fechaFin
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerEmpleadosActivos(?int $idOperario): array
    {
        $sql = "
            SELECT Cedula, Nombres
            FROM empleados
            WHERE LOWER(TRIM(Estado)) IN ('activo', '1')
        ";
        $params = [];

        if ($idOperario !== null) {
            $sql .= " AND Cedula = :idOperario";
            $params[':idOperario'] = $idOperario;
        }

        $sql .= " ORDER BY Nombres";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerRegistrosHoras(
        string $fechaInicio,
        string $fechaFin,
        ?int $idOperario
    ): array {
        $sql = "
            SELECT hh.idHorasHombre, hh.Fecha, hh.idOperario, hh.idSupervisor,
                COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,
                hh.idProyecto, p.Descripcion AS Proyecto, hh.idLabor,
                l.Descripcion AS Labor, hh.tarea, hh.Horas, hh.Notas,
                hh.fecha_registro
            FROM horas_hombre hh
            LEFT JOIN empleados sup ON sup.Cedula = hh.idSupervisor
            LEFT JOIN usuarios supUsuario
                ON sup.Cedula IS NULL AND supUsuario.idEmpleado = hh.idSupervisor
            LEFT JOIN proyectos p ON p.Codigo = hh.idProyecto
            LEFT JOIN labores l ON l.CodigoLabor = hh.idLabor
            WHERE hh.Fecha >= :fechaInicio
                AND hh.Fecha < DATE_ADD(:fechaFin, INTERVAL 1 DAY)
        ";
        $params = [
            ':fechaInicio' => $fechaInicio,
            ':fechaFin' => $fechaFin
        ];

        if ($idOperario !== null) {
            $sql .= " AND hh.idOperario = :idOperario";
            $params[':idOperario'] = $idOperario;
        }

        $sql .= " ORDER BY hh.Fecha, hh.idOperario, hh.idHorasHombre";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerNovedadesPeriodo(
        string $fechaInicio,
        string $fechaFin,
        ?int $idOperario
    ): array {
        $sql = "
            SELECT n.idRegistroNovedad, n.IdNovedad, c.Tipo, c.Descripcion, c.rango,
                n.idOperario, n.fecha_novedad,
                n.HorasPorDia AS Horas, n.HorasPorDia, n.Notas
            FROM novedades_personal n
            INNER JOIN catalogo_novedades c ON c.IdNovedad = n.IdNovedad
            WHERE n.fecha_novedad BETWEEN :fechaInicio AND :fechaFin
        ";
        $params = [
            ':fechaInicio' => $fechaInicio,
            ':fechaFin' => $fechaFin
        ];

        if ($idOperario !== null) {
            $sql .= " AND n.idOperario = :idOperario";
            $params[':idOperario'] = $idOperario;
        }

        $sql .= " ORDER BY n.fecha_novedad, n.idOperario, n.idRegistroNovedad";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
