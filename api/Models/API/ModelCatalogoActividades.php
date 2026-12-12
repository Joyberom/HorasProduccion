<?php

require_once __DIR__ . '/../Conexion.php';

class ModelCatalogoActividades
{
    public function mdlListar(): array
    {
        $stmt = Conexion::conectar()->query("
            SELECT IdActividad, Actividad, Descripcion, Activo, fecha_registro, ultima_actualizacion
            FROM catalogo_actividades
            ORDER BY Actividad, IdActividad
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtener(int $idActividad): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT IdActividad, Actividad, Descripcion, Activo, fecha_registro, ultima_actualizacion
            FROM catalogo_actividades
            WHERE IdActividad = :idActividad
            LIMIT 1
        ");
        $stmt->execute([':idActividad' => $idActividad]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function mdlCrear(array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            INSERT INTO catalogo_actividades (Actividad, Descripcion, Activo)
            VALUES (:actividad, :descripcion, :activo)
        ");
        $stmt->bindValue(':actividad', $datos['Actividad'], PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $datos['Descripcion'], PDO::PARAM_STR);
        $this->bindActivo($stmt, $datos);
        $stmt->execute();
        return $this->mdlObtener((int) Conexion::conectar()->lastInsertId());
    }

    public function mdlActualizar(int $idActividad, array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            UPDATE catalogo_actividades
            SET Actividad = :actividad, Descripcion = :descripcion, Activo = :activo
            WHERE IdActividad = :idActividad
        ");
        $stmt->bindValue(':actividad', $datos['Actividad'], PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $datos['Descripcion'], PDO::PARAM_STR);
        $this->bindActivo($stmt, $datos);
        $stmt->bindValue(':idActividad', $idActividad, PDO::PARAM_INT);
        $stmt->execute();
        return $this->mdlObtener($idActividad);
    }

    private function bindActivo(PDOStatement $stmt, array $datos): void
    {
        $activo = array_key_exists('Activo', $datos) ? $datos['Activo'] : 'si';
        $stmt->bindValue(':activo', $activo, $activo === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    }

    public function mdlEliminar(int $idActividad): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM catalogo_actividades
            WHERE IdActividad = :idActividad
        ");
        $stmt->execute([':idActividad' => $idActividad]);
        return $stmt->rowCount() > 0;
    }
}
