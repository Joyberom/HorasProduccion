
<?php

require_once __DIR__ . '/../../Conexion.php';

class ModelReporteHorasMaquina
{
    /**
     * ============================================================
     * RESUMEN GENERAL
     * ============================================================
     *
     * Total de horas de maquinaria en un período.
     */
    public function resumen($fechaInicio, $fechaFin)
    {
        $conexion = Conexion::conectar();
        $sql = "
            SELECT
                COUNT(*) AS Registros,
                COALESCE(SUM(hm.Horas), 0) AS TotalHoras,
                COUNT(DISTINCT hm.idMaquinaria) AS Maquinas,
                COUNT(DISTINCT hm.idProyecto) AS Proyectos,
                COUNT(DISTINCT DATE(hm.Fecha)) AS DiasTrabajados,
                COALESCE(AVG(hm.Horas), 0) AS PromedioHorasRegistro
            FROM horas_maquina hm
            WHERE hm.Fecha >= :fecha_inicio
              AND hm.Fecha < DATE_ADD(:fecha_fin, INTERVAL 1 DAY)
        ";
        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':fecha_inicio', $fechaInicio);
        $stmt->bindValue(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * ============================================================
     * REPORTE POR MÁQUINA
     * ============================================================
     *
     * Muestra el total de horas de una máquina
     * durante el período seleccionado.
     */
    public function porMaquina($idMaquinaria, $fechaInicio, $fechaFin)
    {
        $conexion = Conexion::conectar();
        $sql = "
            SELECT
                m.idMaquinaria,
                m.Maquinaria,
                m.Descripcion,
                COALESCE(SUM(hm.Horas), 0) AS TotalHoras,
                COUNT(*) AS Registros,
                COUNT(DISTINCT DATE(hm.Fecha)) AS DiasTrabajados,
                COUNT(DISTINCT hm.idProyecto) AS Proyectos
            FROM horas_maquina hm
            INNER JOIN maquinaria m
                ON m.idMaquinaria = hm.idMaquinaria
            WHERE hm.idMaquinaria = :idMaquinaria
              AND hm.Fecha >= :fecha_inicio
              AND hm.Fecha < DATE_ADD(:fecha_fin, INTERVAL 1 DAY)
            GROUP BY
                m.idMaquinaria,
                m.Maquinaria,
                m.Descripcion
        ";
        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':idMaquinaria', $idMaquinaria, PDO::PARAM_INT);
        $stmt->bindValue(':fecha_inicio', $fechaInicio);
        $stmt->bindValue(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * ============================================================
     * MÁQUINA → PROYECTOS
     * ============================================================
     *
     * Este es el reporte principal.
     *
     * Indica EN QUÉ PROYECTOS trabajó una máquina
     * y cuántas horas trabajó en cada proyecto.
     */
    public function maquinaProyectos($idMaquinaria, $fechaInicio, $fechaFin)
    {
        $conexion = Conexion::conectar();
        $sql = "
            SELECT
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion,
                hm.idProyecto,
                p.Descripcion AS ProyectoDescripcion,
                SUM(hm.Horas) AS Horas,
                COUNT(*) AS Registros,
                COUNT(DISTINCT DATE(hm.Fecha)) AS DiasTrabajados
            FROM horas_maquina hm
                INNER JOIN maquinaria m
                ON m.idMaquinaria = hm.idMaquinaria
                INNER JOIN proyectos p
                ON p.Codigo = hm.idProyecto
            WHERE hm.idMaquinaria = :idMaquinaria
                AND hm.Fecha >= :fecha_inicio
                AND hm.Fecha < DATE_ADD(:fecha_fin, INTERVAL 1 DAY)
            GROUP BY
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion,
                hm.idProyecto,
                p.Descripcion
            ORDER BY SUM(hm.Horas) DESC
        ";
        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':idMaquinaria', $idMaquinaria, PDO::PARAM_INT);
        $stmt->bindValue(':fecha_inicio', $fechaInicio);
        $stmt->bindValue(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * ============================================================
     * REPORTE POR PROYECTO
     * ============================================================
     *
     * Muestra cuánto tiempo de maquinaria utilizó un proyecto.
     */
    public function porProyecto($idProyecto, $fechaInicio, $fechaFin)
    {
        $conexion = Conexion::conectar();
        $sql = "
            SELECT
                p.Codigo AS idProyecto,
                p.Descripcion AS ProyectoDescripcion,
                COALESCE(SUM(hm.Horas), 0) AS TotalHoras,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hm.idMaquinaria) AS Maquinas,
                COUNT(DISTINCT DATE(hm.Fecha)) AS DiasTrabajados
            FROM horas_maquina hm
            INNER JOIN proyectos p
                ON p.Codigo = hm.idProyecto
            WHERE hm.idProyecto = :idProyecto
              AND hm.Fecha >= :fecha_inicio
              AND hm.Fecha < DATE_ADD(:fecha_fin, INTERVAL 1 DAY)
            GROUP BY
                p.Codigo,
                p.Descripcion
        ";
        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':idProyecto', $idProyecto);
        $stmt->bindValue(':fecha_inicio', $fechaInicio);
        $stmt->bindValue(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    /**
     * ============================================================
     * PROYECTO → MÁQUINAS
     * ============================================================
     *
     * Indica qué máquinas trabajaron en un proyecto
     * y cuántas horas aportó cada una.
     */
    public function proyectoMaquinas($idProyecto, $fechaInicio, $fechaFin)
    {
        $conexion = Conexion::conectar();
        $sql = "
            SELECT
                hm.idProyecto,
                p.Descripcion AS ProyectoDescripcion,
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion,
                SUM(hm.Horas) AS Horas,
                COUNT(*) AS Registros,
                COUNT(DISTINCT DATE(hm.Fecha)) AS DiasTrabajados
            FROM horas_maquina hm
            INNER JOIN maquinaria m
                ON m.idMaquinaria = hm.idMaquinaria
            INNER JOIN proyectos p
                ON p.Codigo = hm.idProyecto
            WHERE hm.idProyecto = :idProyecto
              AND hm.Fecha >= :fecha_inicio
              AND hm.Fecha < DATE_ADD(:fecha_fin, INTERVAL 1 DAY)
            GROUP BY
                hm.idProyecto,
                p.Descripcion,
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion
            ORDER BY
                Horas DESC
        ";
        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':idProyecto', $idProyecto);
        $stmt->bindValue(':fecha_inicio', $fechaInicio);
        $stmt->bindValue(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * ============================================================
     * DETALLE
     * ============================================================
     *
     * Devuelve los registros originales de horas_maquina.
     *
     * Permite filtros opcionales:
     * - supervisor
     * - máquina
     * - proyecto
     */
    public function detalle(
        $fechaInicio,
        $fechaFin,
        $idSupervisor = null,
        $idMaquinaria = null,
        $idProyecto = null
    ) {
        $conexion = Conexion::conectar();
        $sql = "
            SELECT
                hm.idHorasMaquina,
                hm.Fecha,
                hm.idSupervisor,
                COALESCE(e.Nombres, u.Nombre) AS Supervisor,
                hm.idMaquinaria,
                m.Maquinaria,
                m.Descripcion AS MaquinariaDescripcion,
                hm.idProyecto,
                p.Descripcion AS ProyectoDescripcion,
                hm.Horas,
                hm.Notas,
                hm.fecha_registro,
                hm.ultima_actualizacion
            FROM horas_maquina hm
            LEFT JOIN empleados e
                ON e.Cedula = hm.idSupervisor
            LEFT JOIN usuarios u
                ON e.Cedula IS NULL
                AND u.idEmpleado = hm.idSupervisor
            INNER JOIN maquinaria m
                ON m.idMaquinaria = hm.idMaquinaria
            INNER JOIN proyectos p
                ON p.Codigo = hm.idProyecto
            WHERE hm.Fecha >= :fecha_inicio
              AND hm.Fecha < DATE_ADD(:fecha_fin, INTERVAL 1 DAY)
        ";
        $params = [
            ':fecha_inicio' => $fechaInicio,
            ':fecha_fin' => $fechaFin
        ];


        /*
         * --------------------------------------------------------
         * FILTRO SUPERVISOR
         * --------------------------------------------------------
         */
        if ($idSupervisor !== null && $idSupervisor !== '') {
            $sql .= "
                AND hm.idSupervisor = :idSupervisor
            ";
            $params[':idSupervisor'] = $idSupervisor;
        }


        /*
         * --------------------------------------------------------
         * FILTRO MÁQUINA
         * --------------------------------------------------------
         */
        if ($idMaquinaria !== null && $idMaquinaria !== '') {
            $sql .= "
                AND hm.idMaquinaria = :idMaquinaria
            ";
            $params[':idMaquinaria'] = $idMaquinaria;
        }


        /*
         * --------------------------------------------------------
         * FILTRO PROYECTO
         * --------------------------------------------------------
         */
        if ($idProyecto !== null && $idProyecto !== '') {
            $sql .= "
                AND hm.idProyecto = :idProyecto
            ";
            $params[':idProyecto'] = $idProyecto;
        }
        $sql .= "
            ORDER BY
                hm.Fecha DESC,
                hm.idHorasMaquina DESC
        ";
        $stmt = $conexion->prepare($sql);
        foreach ($params as $param => $value) {
            if ($param === ':idSupervisor' || $param === ':idMaquinaria') {
                $stmt->bindValue($param, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($param, $value);
            }
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
