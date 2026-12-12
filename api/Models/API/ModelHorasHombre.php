<?php

require_once __DIR__ . '/../Conexion.php';

class ModelHorasHombre
{
    /* ============================================================
       OBTENER TODAS LAS HORAS HOMBRE
    ============================================================ */
    public function mdlObtenerTodasHorasHombre(
        ?string $fechaInicio = null,
        ?string $fechaFin = null
    ) {
        if (($fechaInicio === null) !== ($fechaFin === null)) {
            throw new InvalidArgumentException(
                'Las fechas de inicio y fin deben proporcionarse juntas.'
            );
        }

        $pdo = Conexion::conectar();
        $params = [];
        $filtroFecha = '';

        if ($fechaInicio !== null && $fechaFin !== null) {
            $filtroFecha = "
                WHERE hh.Fecha BETWEEN :fecha_inicio AND :fecha_fin
            ";
            $params = [
                ':fecha_inicio' => $fechaInicio,
                ':fecha_fin' => $fechaFin
            ];
        }

        $sql = "
            SELECT
                hh.idHorasHombre,
                hh.Fecha,

                hh.idSupervisor,
                COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,

                hh.idOperario,
                ope.Nombres AS Operario,

                hh.idProyecto,
                p.Descripcion AS Proyecto,
                p.OrdenFabricacion AS OrdenFabricacion,

                hh.idLabor,
                l.Descripcion AS Labor,
                l.Codigoylabor AS Codigo_Labor,

                hh.tarea,

                hh.Horas,
                hh.Notas,
                hh.Origen,

                hh.fecha_registro,
                hh.ultima_actualizacion

            FROM horas_hombre hh

            LEFT JOIN empleados sup
                ON sup.Cedula = hh.idSupervisor
            LEFT JOIN usuarios supUsuario
                ON sup.Cedula IS NULL
                AND supUsuario.idEmpleado = hh.idSupervisor

            INNER JOIN empleados ope
                ON ope.Cedula = hh.idOperario

            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto

            INNER JOIN labores l
                ON l.CodigoLabor = hh.idLabor

            $filtroFecha

            ORDER BY
                hh.Fecha DESC,
                hh.idHorasHombre DESC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /* ============================================================
       OBTENER HORAS HOMBRE POR ID
    ============================================================ */
    public function mdlObtenerHorasHombrePorId(int $id)
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT
                hh.idHorasHombre,
                hh.Fecha,

                hh.idSupervisor,
                COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,

                hh.idOperario,
                ope.Nombres AS Operario,

                hh.idProyecto,
                p.Descripcion AS Proyecto,
                p.OrdenFabricacion AS OrdenFabricacion,

                hh.idLabor,
                l.Descripcion AS Labor,
                l.Codigoylabor AS Codigo_Labor,

                hh.tarea,

                hh.Horas,
                hh.Notas,
                hh.Origen,

                hh.fecha_registro,
                hh.ultima_actualizacion

            FROM horas_hombre hh

            LEFT JOIN empleados sup
                ON sup.Cedula = hh.idSupervisor
            LEFT JOIN usuarios supUsuario
                ON sup.Cedula IS NULL
                AND supUsuario.idEmpleado = hh.idSupervisor

            INNER JOIN empleados ope
                ON ope.Cedula = hh.idOperario

            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto

            INNER JOIN labores l
                ON l.CodigoLabor = hh.idLabor

            WHERE hh.idHorasHombre = :id

            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    /* ============================================================
       EXISTE
    ============================================================ */
    public function mdlExisteHorasHombre(int $id): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            SELECT 1
            FROM horas_hombre
            WHERE idHorasHombre = :id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlExisteIdSupervisor(int $id): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            SELECT
                EXISTS (
                    SELECT 1
                    FROM empleados
                    WHERE Cedula = :cedula
                )
                OR EXISTS (
                    SELECT 1
                    FROM usuarios
                    WHERE idEmpleado = :idEmpleado
                )
        ");

        $stmt->execute([
            ':cedula' => $id,
            ':idEmpleado' => $id
        ]);

        return (bool) $stmt->fetchColumn();
    }

    /* ============================================================
       CREAR HORAS HOMBRE
    ============================================================ */
    public function mdlCrearHorasHombre(array $datos)
    {
        $pdo = Conexion::conectar();

        $sql = "
            INSERT INTO horas_hombre
            (
                Fecha,
                idSupervisor,
                idOperario,
                idProyecto,
                idLabor,
                tarea,
                Horas,
                Notas,
                Origen
            )
            VALUES
            (
                :fecha,
                :supervisor,
                :operario,
                :proyecto,
                :labor,
                :tarea,
                :horas,
                :notas,
                :origen
            )
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([

            ':fecha' => $datos['Fecha'],

            ':supervisor' =>
                $datos['idSupervisor'],

            ':operario' =>
                $datos['idOperario'],

            ':proyecto' =>
                $datos['idProyecto'],

            ':labor' =>
                $datos['idLabor'],

            ':tarea' =>
                $datos['tarea'],

            ':horas' =>
                $datos['Horas'],

            ':notas' =>
                $datos['Notas'],

            ':origen' =>
                $datos['Origen']
        ]);

        $id = (int) $pdo->lastInsertId();

        return $this->mdlObtenerHorasHombrePorId($id);
    }

    /* ============================================================
       ACTUALIZAR HORAS HOMBRE
    ============================================================ */
    public function mdlActualizarHorasHombre(
        int $id,
        array $datos
    ) {
        if (empty($datos)) {

            return $this->mdlObtenerHorasHombrePorId($id);
        }

        $set = [];
        $params = [
            ':id' => $id
        ];

        foreach ($datos as $campo => $valor) {

            $set[] =
                "`$campo` = :$campo";

            $params[":$campo"] =
                $valor;
        }

        $pdo = Conexion::conectar();

        $sql = "
            UPDATE horas_hombre
            SET " . implode(', ', $set) . "
            WHERE idHorasHombre = :id
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute($params);

        return $this->mdlObtenerHorasHombrePorId($id);
    }

    /* ============================================================
       ELIMINAR HORAS HOMBRE
    ============================================================ */
    public function mdlEliminarHorasHombre(
        int $id
    ): bool {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            DELETE FROM horas_hombre
            WHERE idHorasHombre = :id
        ");

        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}
