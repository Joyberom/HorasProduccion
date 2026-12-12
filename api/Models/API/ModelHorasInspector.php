<?php

require_once __DIR__ . '/../Conexion.php';

class ModelHorasInspector
{
    public function mdlObtenerTodas(array $filtros = []): array
    {
        $sql = "
            SELECT
                hi.idHorasInspector, hi.Fecha, hi.CedulaInspector,
                i.Nombre AS Inspector, hi.idProyecto,
                p.Descripcion AS Proyecto, hi.Actividad,
                ai.Descripcion AS DescripcionActividad, hi.Horas,
                hi.hora_inicio, hi.hora_fin, hi.Notas,
                hi.fecha_registro, hi.ultima_actualizacion
            FROM horas_inspector_asme hi
            INNER JOIN inspector i ON i.Cedula = hi.CedulaInspector
            INNER JOIN proyectos p ON p.Codigo = hi.idProyecto
            INNER JOIN actividades_inspector ai ON ai.Actividad = hi.Actividad
            WHERE 1 = 1
        ";
        $parametros = [];

        if (isset($filtros['fecha_inicio'])) {
            $sql .= ' AND hi.Fecha >= :fecha_inicio';
            $parametros[':fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if (isset($filtros['fecha_fin'])) {
            $sql .= ' AND hi.Fecha <= :fecha_fin';
            $parametros[':fecha_fin'] = $filtros['fecha_fin'];
        }
        if (isset($filtros['CedulaInspector'])) {
            $sql .= ' AND hi.CedulaInspector = :cedula_inspector';
            $parametros[':cedula_inspector'] = $filtros['CedulaInspector'];
        }
        if (isset($filtros['idProyecto'])) {
            $sql .= ' AND hi.idProyecto = :id_proyecto';
            $parametros[':id_proyecto'] = $filtros['idProyecto'];
        }
        if (isset($filtros['Actividad'])) {
            $sql .= ' AND hi.Actividad = :actividad';
            $parametros[':actividad'] = $filtros['Actividad'];
        }

        $sql .= ' ORDER BY hi.Fecha DESC, hi.idHorasInspector DESC';
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerPorId(int $id): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT
                hi.idHorasInspector, hi.Fecha, hi.CedulaInspector,
                i.Nombre AS Inspector, hi.idProyecto,
                p.Descripcion AS Proyecto, hi.Actividad,
                ai.Descripcion AS DescripcionActividad, hi.Horas,
                hi.hora_inicio, hi.hora_fin, hi.Notas,
                hi.fecha_registro, hi.ultima_actualizacion
            FROM horas_inspector_asme hi
            INNER JOIN inspector i ON i.Cedula = hi.CedulaInspector
            INNER JOIN proyectos p ON p.Codigo = hi.idProyecto
            INNER JOIN actividades_inspector ai ON ai.Actividad = hi.Actividad
            WHERE hi.idHorasInspector = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function mdlExiste(int $id): bool
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 1 FROM horas_inspector_asme
            WHERE idHorasInspector = :id LIMIT 1
        ");
        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrear(array $datos): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("
            INSERT INTO horas_inspector_asme
                (Fecha, CedulaInspector, idProyecto, Actividad, Horas, hora_inicio, hora_fin, Notas)
            VALUES
                (:fecha, :cedula_inspector, :proyecto, :actividad, :horas, :hora_inicio, :hora_fin, :notas)
        ");
        $stmt->execute([
            ':fecha' => $datos['Fecha'],
            ':cedula_inspector' => $datos['CedulaInspector'],
            ':proyecto' => $datos['idProyecto'],
            ':actividad' => $datos['Actividad'],
            ':horas' => $datos['Horas'],
            ':hora_inicio' => $datos['hora_inicio'] ?? null,
            ':hora_fin' => $datos['hora_fin'] ?? null,
            ':notas' => $datos['Notas']
        ]);

        return $this->mdlObtenerPorId((int) $pdo->lastInsertId());
    }

    public function mdlActualizar(int $id, array $datos): ?array
    {
        $columnas = [
            'Fecha' => 'Fecha',
            'CedulaInspector' => 'CedulaInspector',
            'idProyecto' => 'idProyecto',
            'Actividad' => 'Actividad',
            'Horas' => 'Horas',
            'hora_inicio' => 'hora_inicio',
            'hora_fin' => 'hora_fin',
            'Notas' => 'Notas'
        ];
        $set = [];
        $parametros = [':id' => $id];
        foreach ($columnas as $campo => $columna) {
            if (array_key_exists($campo, $datos)) {
                $placeholder = ':campo_' . $campo;
                $set[] = "`$columna` = $placeholder";
                $parametros[$placeholder] = $datos[$campo];
            }
        }

        if ($set) {
            $stmt = Conexion::conectar()->prepare(
                'UPDATE horas_inspector_asme SET ' . implode(', ', $set) .
                ' WHERE idHorasInspector = :id'
            );
            $stmt->execute($parametros);
        }

        return $this->mdlObtenerPorId($id);
    }

    public function mdlEliminar(int $id): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM horas_inspector_asme WHERE idHorasInspector = :id
        ");
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
