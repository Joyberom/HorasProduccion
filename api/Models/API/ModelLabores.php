<?php

require_once __DIR__ . '/../Conexion.php';

class ModelLabores
{
    /* ============================================================
       OBTENER TODAS LAS LABORES
    ============================================================ */
    public function mdlObtenerTodasLabores()
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT CodigoLabor,Descripcion,Codigoylabor, fecha_registro,ultima_actualizacion
            FROM labores
            ORDER BY CodigoLabor ASC
        ";
        return $pdo->query($sql)->fetchAll();
    }

    /* ============================================================
       OBTENER LABOR POR CODIGO
    ============================================================ */
    public function mdlObtenerLaborPorCodigo(int $codigoLabor)
    {
        $pdo = Conexion::conectar();
        $sql = "
            SELECT CodigoLabor, Descripcion, Codigoylabor,fecha_registro, ultima_actualizacion
            FROM labores
            WHERE CodigoLabor = :codigoLabor
            LIMIT 1
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':codigoLabor' => $codigoLabor
        ]);
        $resultado = $stmt->fetch();
        return $resultado ?: null;
    }


    /* ============================================================
       VERIFICAR SI EXISTE LABOR
    ============================================================ */
    public function mdlExisteLabor(int $codigoLabor): bool
    {
        $pdo = Conexion::conectar();
        $sql = "
            SELECT 1
            FROM labores
            WHERE CodigoLabor = :codigoLabor
            LIMIT 1
        ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':codigoLabor' => $codigoLabor
        ]);
        return (bool) $stmt->fetchColumn();
    }


    /* ============================================================
       CREAR LABOR
    ============================================================ */
    public function mdlCrearLabor(array $datos)
    {
        $pdo = Conexion::conectar();
        $sql = "
            INSERT INTO labores (CodigoLabor, Descripcion,Codigoylabor)
            VALUES (:codigoLabor,:descripcion,:codigoylabor)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':codigoLabor' => $datos['CodigoLabor'],
            ':descripcion' => $datos['Descripcion'],
            ':codigoylabor' => $datos['Codigoylabor']
        ]);
        return $this->mdlObtenerLaborPorCodigo(
            (int) $datos['CodigoLabor']
        );
    }


    /* ============================================================
       ACTUALIZAR LABOR
    ============================================================ */
    public function mdlActualizarLabor(
        int $codigoLabor,
        array $datos
    ) {
        if (empty($datos)) {
            return $this->mdlObtenerLaborPorCodigo($codigoLabor);
        }
        $set = [];
        $params = [':codigoLabor' => $codigoLabor];
        foreach ($datos as $campo => $valor) {
            $set[] = "`$campo` = :$campo";
            $params[":$campo"] = $valor;
        }
        $pdo = Conexion::conectar();
        $sql = "UPDATE labores SET " . implode(', ', $set) . " WHERE CodigoLabor = :codigoLabor ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $this->mdlObtenerLaborPorCodigo($codigoLabor);
    }


    /* ============================================================
       ELIMINAR LABOR
    ============================================================ */
    public function mdlEliminarLabor(int $codigoLabor): bool
    {
        $pdo = Conexion::conectar();
        $sql = " DELETE FROM labores WHERE CodigoLabor = :codigoLabor ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':codigoLabor' => $codigoLabor
        ]);
        return $stmt->rowCount() > 0;
    }
}