<?php

require_once __DIR__ . '/../Conexion.php';

class ModelFestivos
{
    public function mdlListar(?string $fecha, ?string $fechaInicio, ?string $fechaFin): array
    {
        $sql = "
            SELECT idFestivo, Fecha, Nombre, Descripcion,
                fecha_registro, ultima_actualizacion
            FROM festivos
        ";
        $params = [];

        if ($fecha !== null) {
            $sql .= " WHERE Fecha = :fecha";
            $params[':fecha'] = $fecha;
        } elseif ($fechaInicio !== null && $fechaFin !== null) {
            $sql .= " WHERE Fecha BETWEEN :fechaInicio AND :fechaFin";
            $params[':fechaInicio'] = $fechaInicio;
            $params[':fechaFin'] = $fechaFin;
        }

        $sql .= " ORDER BY Fecha";
        $stmt = Conexion::conectar()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtener(int $idFestivo): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT idFestivo, Fecha, Nombre, Descripcion,
                fecha_registro, ultima_actualizacion
            FROM festivos
            WHERE idFestivo = :idFestivo
            LIMIT 1
        ");
        $stmt->execute([':idFestivo' => $idFestivo]);
        $festivo = $stmt->fetch(PDO::FETCH_ASSOC);
        return $festivo ?: null;
    }

    public function mdlCrear(array $datos): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("
            INSERT INTO festivos (Fecha, Nombre, Descripcion)
            VALUES (:fecha, :nombre, :descripcion)
        ");
        $stmt->execute([
            ':fecha' => $datos['Fecha'],
            ':nombre' => $datos['Nombre'],
            ':descripcion' => $datos['Descripcion']
        ]);
        return $this->mdlObtener((int) $pdo->lastInsertId());
    }

    public function mdlActualizar(int $idFestivo, array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            UPDATE festivos
            SET Fecha = :fecha, Nombre = :nombre, Descripcion = :descripcion
            WHERE idFestivo = :idFestivo
        ");
        $stmt->execute([
            ':fecha' => $datos['Fecha'],
            ':nombre' => $datos['Nombre'],
            ':descripcion' => $datos['Descripcion'],
            ':idFestivo' => $idFestivo
        ]);
        return $this->mdlObtener($idFestivo);
    }

    public function mdlEliminar(int $idFestivo): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM festivos WHERE idFestivo = :idFestivo
        ");
        $stmt->execute([':idFestivo' => $idFestivo]);
        return $stmt->rowCount() > 0;
    }
}
