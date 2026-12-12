<?php

require_once __DIR__ . '/../Conexion.php';

class ModelNovedadesPersonal
{
    public function mdlListar(
        ?int $idOperario,
        ?int $idNovedad,
        ?string $fechaInicio,
        ?string $fechaFin
    ): array
    {
        $where = [];
        $params = [];

        if ($idOperario !== null) {
            $where[] = 'n.idOperario = :idOperario';
            $params[':idOperario'] = $idOperario;
        }
        if ($idNovedad !== null) {
            $where[] = 'n.IdNovedad = :idNovedad';
            $params[':idNovedad'] = $idNovedad;
        }
        if ($fechaInicio !== null && $fechaFin !== null) {
            $where[] = 'n.fecha_novedad BETWEEN :fechaInicio AND :fechaFin';
            $params[':fechaInicio'] = $fechaInicio;
            $params[':fechaFin'] = $fechaFin;
        }

        $sql = "
            SELECT n.idRegistroNovedad, n.IdNovedad, c.Tipo, c.Descripcion, c.rango,
                n.idOperario, e.Nombres AS Operario,
                n.fecha_novedad AS Fecha,
                n.HorasPorDia AS Horas,
                n.HorasPorDia,
                n.HoraInicio,
                n.HoraFin,
                n.Notas,
                n.idSupervisor,
                n.supervisor,
                n.fecha_registro, n.ultima_actualizacion
            FROM novedades_personal n
            LEFT JOIN empleados e ON e.Cedula = n.idOperario
            LEFT JOIN catalogo_novedades c ON c.IdNovedad = n.IdNovedad
        ";
        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY n.fecha_novedad DESC, e.Nombres, n.idRegistroNovedad DESC';

        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerPorId(int $idRegistroNovedad): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT n.idRegistroNovedad, n.IdNovedad, c.Tipo, c.Descripcion, c.rango,
                n.idOperario, e.Nombres AS Operario,
                n.fecha_novedad AS Fecha,
                n.HorasPorDia AS Horas,
                n.HorasPorDia,
                n.HoraInicio,
                n.HoraFin,
                n.Notas,
                n.idSupervisor,
                n.supervisor,
                n.fecha_registro, n.ultima_actualizacion
            FROM novedades_personal n
            LEFT JOIN empleados e ON e.Cedula = n.idOperario
            LEFT JOIN catalogo_novedades c ON c.IdNovedad = n.IdNovedad
            WHERE n.idRegistroNovedad = :idRegistroNovedad
            LIMIT 1
        ");
        $stmt->execute([':idRegistroNovedad' => $idRegistroNovedad]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function mdlExisteCodigo(int $idNovedad): bool
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 1 FROM catalogo_novedades WHERE IdNovedad = :idNovedad LIMIT 1
        ");
        $stmt->execute([':idNovedad' => $idNovedad]);
        return (bool) $stmt->fetchColumn();
    }

    public function mdlExisteEmpleado(int $idOperario): bool
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 1 FROM empleados WHERE Cedula = :idOperario LIMIT 1
        ");
        $stmt->execute([':idOperario' => $idOperario]);
        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrear(array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            INSERT INTO novedades_personal
                (idOperario, IdNovedad, fecha_novedad, HorasPorDia, HoraInicio, HoraFin, Notas, idSupervisor, supervisor)
            VALUES
                (:idOperario, :idNovedad, :fechaNovedad, :horasPorDia, :horaInicio, :horaFin, :notas, :idSupervisor, :supervisor)
        ");
        $stmt->execute([
            ':idOperario' => $datos['idOperario'],
            ':idNovedad' => $datos['IdNovedad'],
            ':fechaNovedad' => $datos['Fecha'],
            ':horasPorDia' => $datos['HorasPorDia'],
            ':horaInicio' => $datos['HoraInicio'],
            ':horaFin' => $datos['HoraFin'],
            ':notas' => $datos['Notas'],
            ':idSupervisor' => $datos['idSupervisor'],
            ':supervisor' => $datos['supervisor']
        ]);

        return $this->mdlObtenerPorId((int) Conexion::conectar()->lastInsertId());
    }

    public function mdlActualizar(int $idRegistroNovedad, array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            UPDATE novedades_personal
            SET idOperario = :idOperario, IdNovedad = :idNovedad,
                fecha_novedad = :fechaNovedad,
                HorasPorDia = :horasPorDia, HoraInicio = :horaInicio,
                HoraFin = :horaFin, Notas = :notas,
                idSupervisor = :idSupervisor, supervisor = :supervisor
            WHERE idRegistroNovedad = :idRegistroNovedad
        ");
        $stmt->execute([
            ':idOperario' => $datos['idOperario'],
            ':idNovedad' => $datos['IdNovedad'],
            ':fechaNovedad' => $datos['Fecha'],
            ':horasPorDia' => $datos['HorasPorDia'],
            ':horaInicio' => $datos['HoraInicio'],
            ':horaFin' => $datos['HoraFin'],
            ':notas' => $datos['Notas'],
            ':idSupervisor' => $datos['idSupervisor'],
            ':supervisor' => $datos['supervisor'],
            ':idRegistroNovedad' => $idRegistroNovedad
        ]);

        return $this->mdlObtenerPorId($idRegistroNovedad);
    }

    public function mdlEliminar(int $idRegistroNovedad): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM novedades_personal WHERE idRegistroNovedad = :idRegistroNovedad
        ");
        $stmt->execute([':idRegistroNovedad' => $idRegistroNovedad]);
        return $stmt->rowCount() > 0;
    }
}
