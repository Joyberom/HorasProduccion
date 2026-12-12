<?php

require_once __DIR__ . '/../Conexion.php';

class ModelCargos
{
    private const CAMPOS = '
        IdCargo, NombreCargo, Descripcion, Estado,
        fecha_creacion, ultima_actualizacion
    ';

    public function mdlObtenerTodosCargos(): array
    {
        $pdo = Conexion::conectar();
        return $pdo->query(
            'SELECT ' . self::CAMPOS . ' FROM cargos ORDER BY NombreCargo ASC'
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerCargoPorId(int $id): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            'SELECT ' . self::CAMPOS . ' FROM cargos WHERE IdCargo = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $cargo = $stmt->fetch(PDO::FETCH_ASSOC);

        return $cargo ?: null;
    }

    public function mdlExisteCargoPorId(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('SELECT 1 FROM cargos WHERE IdCargo = :id LIMIT 1');
        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlExisteCargoPorNombre(string $nombre): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('SELECT 1 FROM cargos WHERE NombreCargo = :nombre LIMIT 1');
        $stmt->execute([':nombre' => $nombre]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrearCargo(array $datos): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            'INSERT INTO cargos (NombreCargo, Descripcion, Estado)
             VALUES (:nombre, :descripcion, :estado)'
        );
        $stmt->execute([
            ':nombre' => $datos['NombreCargo'],
            ':descripcion' => $datos['Descripcion'],
            ':estado' => $datos['Estado'],
        ]);

        return $this->mdlObtenerCargoPorId((int) $pdo->lastInsertId());
    }

    public function mdlActualizarCargo(int $id, array $datos): ?array
    {
        if (empty($datos)) {
            return $this->mdlObtenerCargoPorId($id);
        }

        $set = [];
        $params = [':id' => $id];
        foreach ($datos as $campo => $valor) {
            $set[] = "`$campo` = :$campo";
            $params[":$campo"] = $valor;
        }

        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare(
            'UPDATE cargos SET ' . implode(', ', $set) . ' WHERE IdCargo = :id'
        );
        $stmt->execute($params);

        return $this->mdlObtenerCargoPorId($id);
    }

    public function mdlEliminarCargo(int $id): bool
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare('DELETE FROM cargos WHERE IdCargo = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
