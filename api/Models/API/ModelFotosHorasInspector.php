<?php

require_once __DIR__ . '/../Conexion.php';

class ModelFotosHorasInspector
{
    public function mdlExisteHorasInspector(int $idHorasInspector): bool
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 1
            FROM horas_inspector_asme
            WHERE idHorasInspector = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $idHorasInspector]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlObtenerPorHorasInspector(int $idHorasInspector): array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT idFoto, idHorasInspector, RutaArchivo, NombreOriginal,
                   TipoMime, TamanoBytes, fecha_registro
            FROM fotos_horas_inspector_asme
            WHERE idHorasInspector = :id
            ORDER BY fecha_registro DESC, idFoto DESC
        ");
        $stmt->execute([':id' => $idHorasInspector]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerPorId(int $idFoto): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT idFoto, idHorasInspector, RutaArchivo, NombreOriginal,
                   TipoMime, TamanoBytes, fecha_registro
            FROM fotos_horas_inspector_asme
            WHERE idFoto = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $idFoto]);
        $foto = $stmt->fetch(PDO::FETCH_ASSOC);

        return $foto ?: null;
    }

    public function mdlCrearVarias(int $idHorasInspector, array $fotos): array
    {
        $pdo = Conexion::conectar();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare("
                INSERT INTO fotos_horas_inspector_asme
                    (idHorasInspector, RutaArchivo, NombreOriginal, TipoMime, TamanoBytes)
                VALUES
                    (:id_horas_inspector, :ruta, :nombre, :mime, :tamano)
            ");
            $ids = [];

            foreach ($fotos as $foto) {
                $stmt->execute([
                    ':id_horas_inspector' => $idHorasInspector,
                    ':ruta' => $foto['RutaArchivo'],
                    ':nombre' => $foto['NombreOriginal'],
                    ':mime' => $foto['TipoMime'],
                    ':tamano' => $foto['TamanoBytes']
                ]);
                $ids[] = (int) $pdo->lastInsertId();
            }

            $resultados = [];
            foreach ($ids as $id) {
                $foto = $this->mdlObtenerPorId($id);
                if ($foto === null) {
                    throw new RuntimeException('No se pudo recuperar una foto recién creada.');
                }
                $resultados[] = $foto;
            }
            $pdo->commit();

            return $resultados;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function mdlActualizar(int $idFoto, array $datos): ?array
    {
        $columnas = [
            'RutaArchivo' => 'RutaArchivo',
            'NombreOriginal' => 'NombreOriginal',
            'TipoMime' => 'TipoMime',
            'TamanoBytes' => 'TamanoBytes'
        ];
        $set = [];
        $parametros = [':id' => $idFoto];
        foreach ($columnas as $campo => $columna) {
            if (array_key_exists($campo, $datos)) {
                $placeholder = ':campo_' . $campo;
                $set[] = "`$columna` = $placeholder";
                $parametros[$placeholder] = $datos[$campo];
            }
        }

        if ($set) {
            $stmt = Conexion::conectar()->prepare(
                'UPDATE fotos_horas_inspector_asme SET ' . implode(', ', $set) .
                ' WHERE idFoto = :id'
            );
            $stmt->execute($parametros);
        }

        return $this->mdlObtenerPorId($idFoto);
    }

    public function mdlEliminar(int $idFoto): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM fotos_horas_inspector_asme
            WHERE idFoto = :id
        ");
        $stmt->execute([':id' => $idFoto]);

        return $stmt->rowCount() > 0;
    }
}
