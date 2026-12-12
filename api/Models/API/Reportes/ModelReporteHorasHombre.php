<?php

require_once __DIR__ . '/../../Conexion.php';

class ModelReporteHorasHombre
{

    /* ============================================================
       CONSTRUIR FILTROS
    ============================================================ */
    private function construirFiltros(array $filtros, &$params)
    {
        $where = "WHERE 1=1";
        $params = [];
        if (!empty($filtros['fecha_inicio'])) {
            $where .= " AND hh.Fecha >= :fecha_inicio";
            $params[':fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if (!empty($filtros['fecha_fin'])) {
            $where .= " AND hh.Fecha <= :fecha_fin";
            $params[':fecha_fin'] = $filtros['fecha_fin'];
        }
        if (!empty($filtros['idSupervisor'])) {
            $where .= " AND hh.idSupervisor = :idSupervisor";
            $params[':idSupervisor'] = $filtros['idSupervisor'];
        }
        if (!empty($filtros['idOperario'])) {
            $where .= " AND hh.idOperario = :idOperario";
            $params[':idOperario'] = $filtros['idOperario'];
        }
        if (!empty($filtros['idProyecto'])) {
            $where .= " AND hh.idProyecto = :idProyecto";
            $params[':idProyecto'] = $filtros['idProyecto'];
        }
        if (!empty($filtros['idLabor'])) {
            $where .= " AND hh.idLabor = :idLabor";
            $params[':idLabor'] = $filtros['idLabor'];
        }
        return $where;
    }


    /* ============================================================
       1. RESUMEN GENERAL
    ============================================================ */
    public function mdlResumenGeneral(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                COUNT(*) AS Registros,
                COALESCE(SUM(hh.Horas), 0) AS TotalHoras,
                COALESCE(AVG(hh.Horas), 0) AS PromedioHorasRegistro,
                COUNT(DISTINCT hh.idOperario) AS Operarios,
                COUNT(DISTINCT hh.idSupervisor) AS Supervisores,
                COUNT(DISTINCT hh.idProyecto) AS Proyectos,
                COUNT(DISTINCT hh.idLabor) AS Labores,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados
            FROM horas_hombre hh
            $where
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        $resultado['Registros'] = (int) $resultado['Registros'];
        $resultado['TotalHoras'] = (float) $resultado['TotalHoras'];
        $resultado['PromedioHorasRegistro'] = (float) $resultado['PromedioHorasRegistro'];
        $resultado['Operarios'] = (int) $resultado['Operarios'];
        $resultado['Supervisores'] = (int) $resultado['Supervisores'];
        $resultado['Proyectos'] = (int) $resultado['Proyectos'];
        $resultado['Labores'] = (int) $resultado['Labores'];
        $resultado['DiasTrabajados'] = (int) $resultado['DiasTrabajados'];
        return $resultado;
    }


    /* ============================================================
       2. RESUMEN DE UN OPERARIO
    ============================================================ */
    public function mdlResumenOperario(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                hh.idOperario,
                ope.Nombres AS Operario,
                COUNT(*) AS Registros,
                ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                ROUND(AVG(hh.Horas), 2) AS PromedioHorasRegistro,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                COUNT(DISTINCT hh.idProyecto) AS Proyectos,
                COUNT(DISTINCT hh.idLabor) AS Labores,
                COUNT(DISTINCT hh.idSupervisor) AS Supervisores
            FROM horas_hombre hh
            INNER JOIN empleados ope
                ON ope.Cedula = hh.idOperario
            $where
            GROUP BY
                hh.idOperario,
                ope.Nombres
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$resultado) {
            return null;
        }
        $resultado['Registros'] = (int) $resultado['Registros'];
        $resultado['TotalHoras'] = (float) $resultado['TotalHoras'];
        $resultado['PromedioHorasRegistro'] = (float) $resultado['PromedioHorasRegistro'];
        $resultado['DiasTrabajados'] = (int) $resultado['DiasTrabajados'];
        $resultado['Proyectos'] = (int) $resultado['Proyectos'];
        $resultado['Labores'] = (int) $resultado['Labores'];
        $resultado['Supervisores'] = (int) $resultado['Supervisores'];
        return $resultado;
    }
    /* ============================================================
       3. PROYECTOS DE UN OPERARIO
    ============================================================ */
    public function mdlProyectosOperario(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                hh.idOperario,
                ope.Nombres AS Operario,
                hh.idProyecto,
                p.Descripcion AS Proyecto,
                ROUND(SUM(hh.Horas), 2) AS Horas,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                COUNT(DISTINCT hh.idLabor) AS Labores
            FROM horas_hombre hh
            INNER JOIN empleados ope
                ON ope.Cedula = hh.idOperario
            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto
            $where
            GROUP BY
                hh.idOperario,
                ope.Nombres,
                hh.idProyecto,
                p.Descripcion
            ORDER BY
                Horas DESC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as &$registro) {
            $registro['Horas'] = (float) $registro['Horas'];
            $registro['Registros'] = (int) $registro['Registros'];
            $registro['DiasTrabajados'] = (int) $registro['DiasTrabajados'];
            $registro['Labores'] = (int) $registro['Labores'];
        }
        return $resultado;
    }


    /* ============================================================
       4. LABORES DE UN OPERARIO
    ============================================================ */
    public function mdlLaboresOperario(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                hh.idOperario,
                ope.Nombres AS Operario,
                hh.idProyecto,
                p.Descripcion AS Proyecto,
                hh.idLabor,
                l.Descripcion AS Labor,
                l.Codigoylabor AS Codigo_Labor,
                ROUND(SUM(hh.Horas), 2) AS Horas,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados
            FROM horas_hombre hh
            INNER JOIN empleados ope
                ON ope.Cedula = hh.idOperario
            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto
            INNER JOIN labores l
                ON l.CodigoLabor = hh.idLabor
            $where
            GROUP BY
                hh.idOperario,
                ope.Nombres,
                hh.idProyecto,
                p.Descripcion,
                hh.idLabor,
                l.Descripcion,
                l.Codigoylabor
            ORDER BY
                hh.idProyecto,
                Horas DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as &$registro) {
            $registro['Horas'] = (float) $registro['Horas'];
            $registro['Registros'] = (int) $registro['Registros'];
            $registro['DiasTrabajados'] = (int) $registro['DiasTrabajados'];
        }
        return $resultado;
    }


    /* ============================================================
       5. RESUMEN DE UN PROYECTO
    ============================================================ */
    public function mdlResumenProyecto(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                hh.idProyecto,
                p.Descripcion AS Proyecto,
                COUNT(*) AS Registros,
                ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                ROUND(AVG(hh.Horas), 2) AS PromedioHorasRegistro,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                COUNT(DISTINCT hh.idOperario) AS Operarios,
                COUNT(DISTINCT hh.idSupervisor) AS Supervisores,
                COUNT(DISTINCT hh.idLabor) AS Labores
            FROM horas_hombre hh
            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto
            $where

            GROUP BY
                hh.idProyecto,
                p.Descripcion
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$resultado) {
            return null;
        }
        $resultado['Registros'] = (int) $resultado['Registros'];
        $resultado['TotalHoras'] = (float) $resultado['TotalHoras'];
        $resultado['PromedioHorasRegistro'] = (float) $resultado['PromedioHorasRegistro'];
        $resultado['DiasTrabajados'] = (int) $resultado['DiasTrabajados'];
        $resultado['Operarios'] = (int) $resultado['Operarios'];
        $resultado['Supervisores'] = (int) $resultado['Supervisores'];
        $resultado['Labores'] = (int) $resultado['Labores'];
        return $resultado;
    }


    /* ============================================================
       6. DETALLE CONSOLIDADO DE UN PROYECTO
    ============================================================ */
    public function mdlDetalleProyecto(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $tablas = "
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
        ";

        $stmt = $pdo->prepare("
            SELECT
                hh.idProyecto,
                p.Descripcion AS Proyecto,
                COUNT(*) AS Registros,
                ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                ROUND(AVG(hh.Horas), 2) AS PromedioHorasRegistro,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                COUNT(DISTINCT hh.idOperario) AS Operarios,
                COUNT(DISTINCT hh.idSupervisor) AS Supervisores,
                COUNT(DISTINCT hh.idLabor) AS Labores,
                COUNT(DISTINCT COALESCE(NULLIF(TRIM(hh.tarea), ''), 'Sin tarea')) AS Tareas,
                COUNT(DISTINCT COALESCE(NULLIF(TRIM(ope.Cargo), ''), 'Sin cargo')) AS Cargos
            $tablas
            $where
            GROUP BY hh.idProyecto, p.Descripcion
        ");
        $stmt->execute($params);
        $resumen = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$resumen) {
            return null;
        }

        foreach (['TotalHoras', 'PromedioHorasRegistro'] as $campo) {
            $resumen[$campo] = (float) $resumen[$campo];
        }
        foreach (['Registros', 'DiasTrabajados', 'Operarios', 'Supervisores', 'Labores', 'Tareas', 'Cargos'] as $campo) {
            $resumen[$campo] = (int) $resumen[$campo];
        }

        $tarea = "COALESCE(NULLIF(TRIM(hh.tarea), ''), 'Sin tarea')";
        $cargo = "COALESCE(NULLIF(TRIM(ope.Cargo), ''), 'Sin cargo')";

        $consultas = [
            'labores' => "
                SELECT
                    hh.idLabor,
                    l.Descripcion AS Labor,
                    l.Codigoylabor AS Codigo_Labor,
                    ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                    COUNT(*) AS Registros,
                    COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                    COUNT(DISTINCT hh.idOperario) AS Operarios
                $tablas
                $where
                GROUP BY hh.idLabor, l.Descripcion, l.Codigoylabor
                ORDER BY TotalHoras DESC, Labor ASC
            ",
            'operariosPorLabor' => "
                SELECT
                    hh.idLabor,
                    ope.Cedula AS idOperario,
                    ope.Nombres AS Operario,
                    $cargo AS Cargo,
                    ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                    COUNT(*) AS Registros,
                    COUNT(DISTINCT hh.Fecha) AS DiasTrabajados
                $tablas
                $where
                GROUP BY hh.idLabor, ope.Cedula, ope.Nombres, $cargo
                ORDER BY hh.idLabor, TotalHoras DESC, Operario ASC
            ",
            'tareas' => "
                SELECT
                    $tarea AS Tarea,
                    ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                    COUNT(*) AS Registros,
                    COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                    COUNT(DISTINCT hh.idOperario) AS Operarios
                $tablas
                $where
                GROUP BY $tarea
                ORDER BY TotalHoras DESC, Tarea ASC
            ",
            'cargos' => "
                SELECT
                    $cargo AS Cargo,
                    ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                    COUNT(*) AS Registros,
                    COUNT(DISTINCT hh.idOperario) AS Operarios
                $tablas
                $where
                GROUP BY $cargo
                ORDER BY TotalHoras DESC, Cargo ASC
            ",
            'empleados' => "
                SELECT
                    ope.Cedula AS idOperario,
                    ope.Nombres AS Operario,
                    $cargo AS Cargo,
                    ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                    COUNT(*) AS Registros,
                    COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                    COUNT(DISTINCT $tarea) AS Tareas
                $tablas
                $where
                GROUP BY ope.Cedula, ope.Nombres, $cargo
                ORDER BY TotalHoras DESC, Operario ASC
            ",
            'porFecha' => "
                SELECT
                    hh.Fecha,
                    ROUND(SUM(hh.Horas), 2) AS TotalHoras,
                    COUNT(*) AS Registros,
                    COUNT(DISTINCT hh.idOperario) AS Operarios,
                    COUNT(DISTINCT $tarea) AS Tareas
                $tablas
                $where
                GROUP BY hh.Fecha
                ORDER BY hh.Fecha ASC
            ",
            'actividades' => "
                SELECT
                    hh.idHorasHombre,
                    hh.Fecha,
                    $tarea AS Tarea,
                    hh.idLabor,
                    l.Descripcion AS Labor,
                    l.Codigoylabor AS Codigo_Labor,
                    hh.idOperario,
                    ope.Nombres AS Operario,
                    $cargo AS Cargo,
                    hh.idSupervisor,
                    COALESCE(sup.Nombres, supUsuario.Nombre) AS Supervisor,
                    hh.Horas,
                    hh.Notas
                $tablas
                $where
                ORDER BY hh.Fecha ASC, hh.idHorasHombre ASC
            "
        ];

        $resultado = [
            'resumen' => $resumen
        ];
        foreach ($consultas as $nombre => $sql) {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($registros as &$registro) {
                if (array_key_exists('TotalHoras', $registro)) {
                    $registro['TotalHoras'] = (float) $registro['TotalHoras'];
                }
                foreach (['Registros', 'DiasTrabajados', 'Operarios', 'Tareas', 'idOperario', 'idLabor', 'idSupervisor', 'idHorasHombre'] as $campo) {
                    if (array_key_exists($campo, $registro)) {
                        $registro[$campo] = (int) $registro[$campo];
                    }
                }
                if (array_key_exists('Horas', $registro)) {
                    $registro['Horas'] = (float) $registro['Horas'];
                }
            }
            unset($registro);
            $resultado[$nombre] = $registros;
        }

        $operariosPorLabor = $resultado['operariosPorLabor'];
        foreach ($resultado['labores'] as &$labor) {
            $labor['empleados'] = array_values(array_filter(
                $operariosPorLabor,
                static function (array $operario) use ($labor): bool {
                    return $operario['idLabor'] === $labor['idLabor'];
                }
            ));
        }
        unset($labor);
        unset($resultado['operariosPorLabor']);

        return $resultado;
    }


    /* ============================================================
       7. LABORES DE UN PROYECTO
    ============================================================ */
    public function mdlLaboresProyecto(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                hh.idProyecto,
                p.Descripcion AS Proyecto,
                hh.idLabor,
                l.Descripcion AS Labor,
                l.Codigoylabor AS Codigo_Labor,
                ROUND(SUM(hh.Horas), 2) AS Horas,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados,
                COUNT(DISTINCT hh.idOperario) AS Operarios,
                COUNT(DISTINCT hh.idSupervisor) AS Supervisores
            FROM horas_hombre hh
            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto
            INNER JOIN labores l
                ON l.CodigoLabor = hh.idLabor
            $where
            GROUP BY
                hh.idProyecto,
                p.Descripcion,
                hh.idLabor,
                l.Descripcion,
                l.Codigoylabor
            ORDER BY
                Horas DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as &$registro) {
            $registro['Horas'] = (float) $registro['Horas'];
            $registro['Registros'] = (int) $registro['Registros'];
            $registro['DiasTrabajados'] = (int) $registro['DiasTrabajados'];
            $registro['Operarios'] = (int) $registro['Operarios'];
            $registro['Supervisores'] = (int) $registro['Supervisores'];
        }
        return $resultado;
    }


    /* ============================================================
       8. OPERARIOS DE UNA LABOR EN UN PROYECTO
    ============================================================ */
    public function mdlOperariosProyectoLabor(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                hh.idProyecto,
                p.Descripcion AS Proyecto,
                hh.idLabor,
                l.Descripcion AS Labor,
                l.Codigoylabor AS Codigo_Labor,
                hh.idOperario,
                ope.Nombres AS Operario,
                ROUND(SUM(hh.Horas), 2) AS Horas,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hh.Fecha) AS DiasTrabajados
            FROM horas_hombre hh
            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto
            INNER JOIN labores l
                ON l.CodigoLabor = hh.idLabor
            INNER JOIN empleados ope
                ON ope.Cedula = hh.idOperario
            $where
            GROUP BY
                hh.idProyecto,
                p.Descripcion,
                hh.idLabor,
                l.Descripcion,
                l.Codigoylabor,
                hh.idOperario,
                ope.Nombres
            ORDER BY
                Horas DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as &$registro) {
            $registro['Horas'] = (float) $registro['Horas'];
            $registro['Registros'] = (int) $registro['Registros'];
            $registro['DiasTrabajados'] = (int) $registro['DiasTrabajados'];
        }
        return $resultado;
    }


    /* ============================================================
       9. DETALLE DE REGISTROS
    ============================================================ */
    public function mdlDetalle(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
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
                hh.idLabor,
                l.Descripcion AS Labor,
                l.Codigoylabor AS Codigo_Labor,
                COALESCE(NULLIF(TRIM(hh.tarea), ''), 'Sin tarea') AS Tarea,
                hh.Horas,
                COALESCE(NULLIF(TRIM(ope.Cargo), ''), 'Sin cargo') AS Cargo,
                hh.Notas,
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
            $where
            ORDER BY
                hh.Fecha DESC,
                hh.idHorasHombre DESC
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as &$registro) {
            $registro['Horas'] = (float) $registro['Horas'];
        }
        return $resultado;
    }


    /* ============================================================
       REPORTE CONSOLIDADO PARA CARGA EN SAP
    ============================================================ */
    public function mdlReporteSap(array $filtros)
    {
        $pdo = Conexion::conectar();
        $where = $this->construirFiltros($filtros, $params);
        $sql = "
            SELECT
                p.OrdenFabricacion AS NumeroOrden,
                p.Codigo AS Proyecto,
                p.Descripcion AS DescripcionProyecto,
                l.CodigoLabor AS CodigoLabor,
                l.Descripcion AS Labor,
                ROUND(SUM(hh.Horas), 2) AS TotalHoras
            FROM horas_hombre hh
            INNER JOIN proyectos p
                ON p.Codigo = hh.idProyecto
            INNER JOIN labores l
                ON l.CodigoLabor = hh.idLabor
            $where
            GROUP BY
                p.OrdenFabricacion,
                p.Codigo,
                p.Descripcion,
                l.Codigoylabor,
                l.Descripcion
            ORDER BY
                p.OrdenFabricacion,
                p.Codigo,
                l.Codigoylabor
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($resultado as &$registro) {
            $registro['TotalHoras'] = (float) $registro['TotalHoras'];
        }
        unset($registro);
        return $resultado;
    }
}