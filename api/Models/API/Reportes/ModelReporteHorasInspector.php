<?php

require_once __DIR__ . '/../../Conexion.php';

class ModelReporteHorasInspector
{
    private function consulta(string $sql, array $filtros): array
    {
        $parametros = [
            ':fecha_inicio' => $filtros['fecha_inicio'],
            ':fecha_fin' => $filtros['fecha_fin']
        ];
        $where = "
            WHERE hi.Fecha >= :fecha_inicio
              AND hi.Fecha <= :fecha_fin
        ";

        if (isset($filtros['CedulaInspector'])) {
            $where .= ' AND hi.CedulaInspector = :cedula_inspector';
            $parametros[':cedula_inspector'] = $filtros['CedulaInspector'];
        }
        if (isset($filtros['idProyecto'])) {
            $where .= ' AND hi.idProyecto = :id_proyecto';
            $parametros[':id_proyecto'] = $filtros['idProyecto'];
        }
        if (isset($filtros['Actividad'])) {
            $where .= ' AND hi.Actividad = :actividad';
            $parametros[':actividad'] = $filtros['Actividad'];
        }

        $stmt = Conexion::conectar()->prepare(str_replace('/*FILTROS*/', $where, $sql));
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function resumen(array $filtros): array
    {
        $resultado = $this->consulta("
            SELECT
                COUNT(*) AS Registros,
                COALESCE(SUM(hi.Horas), 0) AS TotalHoras,
                COALESCE(AVG(hi.Horas), 0) AS PromedioHorasRegistro,
                COUNT(DISTINCT hi.CedulaInspector) AS Inspectores,
                COUNT(DISTINCT hi.idProyecto) AS Proyectos,
                COUNT(DISTINCT hi.Actividad) AS Actividades,
                COUNT(DISTINCT hi.Fecha) AS DiasTrabajados
            FROM horas_inspector_asme hi
            /*FILTROS*/
        ", $filtros);

        return $resultado[0];
    }

    public function porProyecto(array $filtros): array
    {
        return $this->consulta("
            SELECT hi.idProyecto, p.Descripcion AS Proyecto,
                SUM(hi.Horas) AS TotalHoras, COUNT(*) AS Registros,
                COUNT(DISTINCT hi.CedulaInspector) AS Inspectores,
                COUNT(DISTINCT hi.Actividad) AS Actividades,
                COUNT(DISTINCT hi.Fecha) AS DiasTrabajados
            FROM horas_inspector_asme hi
            LEFT JOIN proyectos p ON p.Codigo = hi.idProyecto
            /*FILTROS*/
            GROUP BY hi.idProyecto, p.Descripcion
            ORDER BY TotalHoras DESC, hi.idProyecto
        ", $filtros);
    }

    public function porActividad(array $filtros): array
    {
        return $this->consulta("
            SELECT hi.Actividad, ai.Descripcion AS DescripcionActividad,
                SUM(hi.Horas) AS TotalHoras,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hi.CedulaInspector) AS Inspectores,
                COUNT(DISTINCT hi.idProyecto) AS Proyectos,
                COUNT(DISTINCT hi.Fecha) AS DiasTrabajados
            FROM horas_inspector_asme hi
            LEFT JOIN actividades_inspector ai ON ai.Actividad = hi.Actividad
            /*FILTROS*/
            GROUP BY hi.Actividad, ai.Descripcion
            ORDER BY TotalHoras DESC, hi.Actividad
        ", $filtros);
    }

    public function porInspector(array $filtros): array
    {
        return $this->consulta("
            SELECT hi.CedulaInspector, i.Nombre AS Inspector,
                SUM(hi.Horas) AS TotalHoras, COUNT(*) AS Registros,
                COUNT(DISTINCT hi.idProyecto) AS Proyectos,
                COUNT(DISTINCT hi.Actividad) AS Actividades,
                COUNT(DISTINCT hi.Fecha) AS DiasTrabajados
            FROM horas_inspector_asme hi
            LEFT JOIN inspector i ON i.Cedula = hi.CedulaInspector
            /*FILTROS*/
            GROUP BY hi.CedulaInspector, i.Nombre
            ORDER BY TotalHoras DESC, i.Nombre
        ", $filtros);
    }

    public function porDia(array $filtros): array
    {
        return $this->consulta("
            SELECT hi.Fecha, SUM(hi.Horas) AS TotalHoras,
                COUNT(*) AS Registros,
                COUNT(DISTINCT hi.CedulaInspector) AS Inspectores,
                COUNT(DISTINCT hi.idProyecto) AS Proyectos
            FROM horas_inspector_asme hi
            /*FILTROS*/
            GROUP BY hi.Fecha
            ORDER BY hi.Fecha
        ", $filtros);
    }

    public function porMes(array $filtros): array
    {
        return $this->consulta("
            SELECT DATE_FORMAT(hi.Fecha, '%Y-%m') AS Mes,
                SUM(hi.Horas) AS TotalHoras, COUNT(*) AS Registros,
                COUNT(DISTINCT hi.CedulaInspector) AS Inspectores,
                COUNT(DISTINCT hi.idProyecto) AS Proyectos
            FROM horas_inspector_asme hi
            /*FILTROS*/
            GROUP BY DATE_FORMAT(hi.Fecha, '%Y-%m')
            ORDER BY Mes
        ", $filtros);
    }

    public function porProyectoActividad(array $filtros): array
    {
        return $this->consulta("
            SELECT hi.idProyecto, p.Descripcion AS Proyecto, hi.Actividad,
                ai.Descripcion AS DescripcionActividad,
                SUM(hi.Horas) AS TotalHoras, COUNT(*) AS Registros,
                COUNT(DISTINCT hi.CedulaInspector) AS Inspectores
            FROM horas_inspector_asme hi
            LEFT JOIN proyectos p ON p.Codigo = hi.idProyecto
            LEFT JOIN actividades_inspector ai ON ai.Actividad = hi.Actividad
            /*FILTROS*/
            GROUP BY hi.idProyecto, p.Descripcion, hi.Actividad, ai.Descripcion
            ORDER BY hi.idProyecto, TotalHoras DESC
        ", $filtros);
    }

    public function detalle(array $filtros): array
    {
        return $this->consulta("
            SELECT hi.idHorasInspector, hi.Fecha, hi.CedulaInspector,
                i.Nombre AS Inspector, hi.idProyecto,
                p.Descripcion AS Proyecto, hi.Actividad,
                ai.Descripcion AS DescripcionActividad, hi.Horas, hi.Notas
            FROM horas_inspector_asme hi
            LEFT JOIN inspector i ON i.Cedula = hi.CedulaInspector
            LEFT JOIN proyectos p ON p.Codigo = hi.idProyecto
            LEFT JOIN actividades_inspector ai ON ai.Actividad = hi.Actividad
            /*FILTROS*/
            ORDER BY hi.Fecha DESC, hi.idHorasInspector DESC
        ", $filtros);
    }

    public function dashboard(array $filtros): array
    {
        return [
            'resumen' => $this->resumen($filtros),
            'porProyecto' => $this->porProyecto($filtros),
            'porActividad' => $this->porActividad($filtros),
            'porInspector' => $this->porInspector($filtros),
            'porDia' => $this->porDia($filtros),
            'porMes' => $this->porMes($filtros),
            'porProyectoActividad' => $this->porProyectoActividad($filtros)
        ];
    }
}
