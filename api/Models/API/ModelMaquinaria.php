<?php

require_once __DIR__ . '/../Conexion.php';

class ModelMaquinaria
{
    public function mdlObtenerTodasMaquinaria()
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT idMaquinaria, Descripcion, Maquinaria, fecha_registro, ultima_actualizacion
            FROM maquinaria
            ORDER BY idMaquinaria DESC
        ";

        return $pdo->query($sql)->fetchAll();
    }

    public function mdlObtenerMaquinariaPorId(int $id)
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT idMaquinaria, Descripcion, Maquinaria, fecha_registro, ultima_actualizacion
            FROM maquinaria
            WHERE idMaquinaria = :id
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function mdlExisteMaquinaria(int $id): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("SELECT 1 FROM maquinaria WHERE idMaquinaria = :id LIMIT 1");
        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrearMaquinaria(array $datos)
    {
        $pdo = Conexion::conectar();

        $sql = "
            INSERT INTO maquinaria (idMaquinaria, Descripcion, Maquinaria)
            VALUES (:id, :descripcion, :maquinaria)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'          => $datos['idMaquinaria'],
            ':descripcion' => $datos['Descripcion'],
            ':maquinaria'  => $datos['Maquinaria'],
        ]);

        return $this->mdlObtenerMaquinariaPorId((int) $datos['idMaquinaria']);
    }

    public function mdlActualizarMaquinaria(int $id, array $datos)
    {
        if (empty($datos)) {
            return $this->mdlObtenerMaquinariaPorId($id);
        }

        $set = [];
        $params = [':id' => $id];

        foreach ($datos as $campo => $valor) {
            $set[] = "`$campo` = :$campo";
            $params[":$campo"] = $valor;
        }

        $pdo = Conexion::conectar();

        $sql = "UPDATE maquinaria SET " . implode(', ', $set) . " WHERE idMaquinaria = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $this->mdlObtenerMaquinariaPorId($id);
    }

    public function mdlEliminarMaquinaria(int $id): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("DELETE FROM maquinaria WHERE idMaquinaria = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}