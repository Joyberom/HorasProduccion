<?php

require_once __DIR__ . '/../Conexion.php';

class ModelActividadesInspector
{
    public function mdlListar(): array
    {
        $stmt = Conexion::conectar()->query("
            SELECT
                Actividad, area, Descripcion,
                fecha_registro, ultima_actualizacion
            FROM actividades_inspector
            ORDER BY Actividad
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtener(int $actividad): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT
                Actividad, area, Descripcion,
                fecha_registro, ultima_actualizacion
            FROM actividades_inspector
            WHERE Actividad = :actividad
            LIMIT 1
        ");
        $stmt->execute([':actividad' => $actividad]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function mdlCrear(array $datos): ?array
    {
        $pdo = Conexion::conectar();
        $stmt = $pdo->prepare("
            INSERT INTO actividades_inspector (area, Descripcion)
            VALUES (:area, :descripcion)
        ");
        $stmt->bindValue(':area', $datos['area'], PDO::PARAM_STR);
        $stmt->bindValue(
            ':descripcion',
            $datos['Descripcion'],
            $datos['Descripcion'] === null ? PDO::PARAM_NULL : PDO::PARAM_STR
        );
        $stmt->execute();

        return $this->mdlObtener((int) $pdo->lastInsertId());
    }

    public function mdlActualizar(int $actividad, array $datos): ?array
    {
        $set = [];
        $parametros = [':actividad' => $actividad];
        if (array_key_exists('area', $datos)) {
            $set[] = 'area = :area';
            $parametros[':area'] = $datos['area'];
        }
        if (array_key_exists('Descripcion', $datos)) {
            $set[] = 'Descripcion = :descripcion';
            $parametros[':descripcion'] = $datos['Descripcion'];
        }

        if ($set) {
            $stmt = Conexion::conectar()->prepare(
                'UPDATE actividades_inspector SET ' . implode(', ', $set) .
                ' WHERE Actividad = :actividad'
            );
            foreach ($parametros as $parametro => $valor) {
                $stmt->bindValue(
                    $parametro,
                    $valor,
                    $parametro === ':actividad'
                        ? PDO::PARAM_INT
                        : ($valor === null ? PDO::PARAM_NULL : PDO::PARAM_STR)
                );
            }
            $stmt->execute();
        }

        return $this->mdlObtener($actividad);
    }

    public function mdlEliminar(int $actividad): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM actividades_inspector
            WHERE Actividad = :actividad
        ");
        $stmt->execute([':actividad' => $actividad]);

        return $stmt->rowCount() > 0;
    }
}
