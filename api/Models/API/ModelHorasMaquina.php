<?php

require_once __DIR__ . '/../Conexion.php';

class ModelHorasMaquina {

    /* ============================================================
       OBTENER TODAS LAS HORAS MAQUINA
    ============================================================ */
    public function mdlObtenerTodasHorasMaquina() {

        $pdo = Conexion::conectar();

        $sql = "
            SELECT
                hm.idHorasMaquina,
                hm.Fecha,
                hm.idSupervisor,
                COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion AS DescripcionMaquinaria,
                hm.idProyecto,
                p.Descripcion AS Proyecto,
                hm.Horas,
                hm.Notas,
                hm.fecha_registro,
                hm.ultima_actualizacion
            FROM horas_maquina hm
            LEFT JOIN empleados sup
                ON sup.Cedula = hm.idSupervisor
            LEFT JOIN usuarios supUsuario
                ON sup.Cedula IS NULL
                AND supUsuario.idEmpleado = hm.idSupervisor
            INNER JOIN maquinaria m
                ON m.idMaquinaria = hm.idMaquinaria
            INNER JOIN proyectos p
                ON p.Codigo = hm.idProyecto
            ORDER BY hm.Fecha DESC, hm.idHorasMaquina DESC
        ";

        return $pdo->query($sql)->fetchAll();
    }

    /* ============================================================
       OBTENER HORAS MAQUINA POR ID
    ============================================================ */
    public function mdlObtenerHorasMaquinaPorId(int $id) {

        $pdo = Conexion::conectar();

        $sql = "
            SELECT
                hm.idHorasMaquina,
                hm.Fecha,
                hm.idSupervisor,
                COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion AS DescripcionMaquinaria,
                hm.idProyecto,
                p.Descripcion AS Proyecto,
                hm.Horas,
                hm.Notas,
                hm.fecha_registro,
                hm.ultima_actualizacion
            FROM horas_maquina hm
            LEFT JOIN empleados sup
                ON sup.Cedula = hm.idSupervisor
            LEFT JOIN usuarios supUsuario
                ON sup.Cedula IS NULL
                AND supUsuario.idEmpleado = hm.idSupervisor
            INNER JOIN maquinaria m
                ON m.idMaquinaria = hm.idMaquinaria
            INNER JOIN proyectos p
                ON p.Codigo = hm.idProyecto
            WHERE hm.idHorasMaquina = :id
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    /* ============================================================
       VERIFICAR SI EXISTE REGISTRO
    ============================================================ */
    public function mdlExisteHorasMaquina(int $id): bool {

        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            SELECT 1
            FROM horas_maquina
            WHERE idHorasMaquina = :id
            LIMIT 1
        ");

        $stmt->execute([':id' => $id]);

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
       CREAR HORAS MAQUINA
    ============================================================ */
    public function mdlCrearHorasMaquina(array $datos) {

        $pdo = Conexion::conectar();

        $sql = "
            INSERT INTO horas_maquina
                (Fecha, idSupervisor, idMaquinaria, idProyecto, Horas, Notas)
            VALUES
                (:fecha, :supervisor, :maquinaria, :proyecto, :horas, :notas)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':fecha'       => $datos['Fecha'],
            ':supervisor'  => $datos['idSupervisor'],
            ':maquinaria'  => $datos['idMaquinaria'],
            ':proyecto'    => $datos['idProyecto'],
            ':horas'       => $datos['Horas'],
            ':notas'       => $datos['Notas']
        ]);

        $id = (int) $pdo->lastInsertId();

        return $this->mdlObtenerHorasMaquinaPorId($id);
    }

    /* ============================================================
       ACTUALIZAR HORAS MAQUINA
    ============================================================ */
    public function mdlActualizarHorasMaquina(int $id, array $datos) {

        if (empty($datos)) {
            return $this->mdlObtenerHorasMaquinaPorId($id);
        }

        $set = [];
        $params = [':id' => $id];

        foreach ($datos as $campo => $valor) {
            $set[] = "`$campo` = :$campo";
            $params[":$campo"] = $valor;
        }

        $pdo = Conexion::conectar();

        $sql = "
            UPDATE horas_maquina
            SET " . implode(', ', $set) . "
            WHERE idHorasMaquina = :id
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $this->mdlObtenerHorasMaquinaPorId($id);
    }

    /* ============================================================
       ELIMINAR HORAS MAQUINA
    ============================================================ */
    public function mdlEliminarHorasMaquina(int $id): bool {

        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            DELETE FROM horas_maquina
            WHERE idHorasMaquina = :id
        ");

        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}