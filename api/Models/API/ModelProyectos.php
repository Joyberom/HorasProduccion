<?php

require_once __DIR__ . '/../Conexion.php';

class ModelProyectos
{
    public function mdlObtenerTodosProyectos()
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT Codigo, Descripcion, Fechainicio, FechaFinalizacion, OrdenFabricacion, Estado,
                   fecha_registro, ultima_actualizacion
            FROM proyectos
            ORDER BY Codigo DESC
        ";

        return $pdo->query($sql)->fetchAll();
    }

    public function mdlObtenerProyectoPorCodigo(string $codigo)
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT Codigo, Descripcion, Fechainicio, FechaFinalizacion, OrdenFabricacion, Estado,
                   fecha_registro, ultima_actualizacion
            FROM proyectos
            WHERE Codigo = :codigo
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':codigo' => $codigo]);

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function mdlExisteProyecto(string $codigo): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("SELECT 1 FROM proyectos WHERE Codigo = :codigo LIMIT 1");
        $stmt->execute([':codigo' => $codigo]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrearProyecto(array $datos)
    {
        $pdo = Conexion::conectar();

        $sql = "
            INSERT INTO proyectos
                (Codigo, Descripcion, Fechainicio, FechaFinalizacion, OrdenFabricacion, Estado)
            VALUES
                (:codigo, :descripcion, :fechainicio, :fechafinalizacion, :ordenfabricacion, :estado)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':codigo'      => $datos['Codigo'],
            ':descripcion' => $datos['Descripcion'],
            ':fechainicio' => $datos['Fechainicio'],
            ':fechafinalizacion' => $datos['FechaFinalizacion'],
            ':ordenfabricacion' => $datos['OrdenFabricacion'],
            ':estado'      => $datos['Estado'],
        ]);

        return $this->mdlObtenerProyectoPorCodigo((string) $datos['Codigo']);
    }

    public function mdlActualizarProyecto(string $codigo, array $datos)
    {
        if (empty($datos)) {
            return $this->mdlObtenerProyectoPorCodigo($codigo);
        }

        $set = [];
        $params = [':codigo' => $codigo];

        foreach ($datos as $campo => $valor) {
            $set[] = "`$campo` = :$campo";
            $params[":$campo"] = $valor;
        }

        $pdo = Conexion::conectar();

        $sql = "UPDATE proyectos SET " . implode(', ', $set) . " WHERE Codigo = :codigo";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $this->mdlObtenerProyectoPorCodigo($codigo);
    }

    public function mdlEliminarProyecto(string $codigo): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("DELETE FROM proyectos WHERE Codigo = :codigo");
        $stmt->execute([':codigo' => $codigo]);

        return $stmt->rowCount() > 0;
    }
}