<?php

require_once __DIR__ . '/../Conexion.php';

class ModelCatalogoNovedades
{
    public function mdlListar(): array
    {
        $stmt = Conexion::conectar()->query("
            SELECT IdNovedad, categoria, Tipo, Descripcion, rango, Masivo, fecha_registro, ultima_actualizacion
            FROM catalogo_novedades
            ORDER BY Tipo, IdNovedad
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtener(int $idNovedad): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT IdNovedad, categoria, Tipo, Descripcion, rango, Masivo, fecha_registro, ultima_actualizacion
            FROM catalogo_novedades
            WHERE IdNovedad = :idNovedad
            LIMIT 1
        ");
        $stmt->execute([':idNovedad' => $idNovedad]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function mdlCrear(array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            INSERT INTO catalogo_novedades (categoria, Tipo, Descripcion, rango, Masivo)
            VALUES (:categoria, :tipo, :descripcion, :rango, :masivo)
        ");
        $this->bindCategoria($stmt, $datos);
        $stmt->bindValue(':tipo', $datos['Tipo'], PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $datos['Descripcion'], PDO::PARAM_STR);
        $this->bindRango($stmt, $datos);
        $this->bindMasivo($stmt, $datos);
        $stmt->execute();
        return $this->mdlObtener((int) Conexion::conectar()->lastInsertId());
    }

    public function mdlActualizar(int $idNovedad, array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            UPDATE catalogo_novedades
            SET categoria = :categoria, Tipo = :tipo, Descripcion = :descripcion, rango = :rango, Masivo = :masivo
            WHERE IdNovedad = :idNovedad
        ");
        $this->bindCategoria($stmt, $datos);
        $stmt->bindValue(':tipo', $datos['Tipo'], PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $datos['Descripcion'], PDO::PARAM_STR);
        $this->bindRango($stmt, $datos);
        $this->bindMasivo($stmt, $datos);
        $stmt->bindValue(':idNovedad', $idNovedad, PDO::PARAM_INT);
        $stmt->execute();
        return $this->mdlObtener($idNovedad);
    }

    private function bindCategoria(PDOStatement $stmt, array $datos): void
    {
        $categoria = array_key_exists('categoria', $datos) ? $datos['categoria'] : null;
        $stmt->bindValue(':categoria', $categoria, $categoria === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    }

    private function bindRango(PDOStatement $stmt, array $datos): void
    {
        $rango = array_key_exists('rango', $datos) ? $datos['rango'] : 'NO';
        $stmt->bindValue(':rango', $rango, $rango === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    }

    private function bindMasivo(PDOStatement $stmt, array $datos): void
    {
        $masivo = array_key_exists('Masivo', $datos) ? $datos['Masivo'] : 'NO';
        $stmt->bindValue(':masivo', $masivo, $masivo === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    }

    public function mdlTieneRegistros(int $idNovedad): bool
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 1 FROM novedades_personal WHERE IdNovedad = :idNovedad LIMIT 1
        ");
        $stmt->execute([':idNovedad' => $idNovedad]);
        return (bool) $stmt->fetchColumn();
    }

    public function mdlEliminar(int $idNovedad): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM catalogo_novedades WHERE IdNovedad = :idNovedad
        ");
        $stmt->execute([':idNovedad' => $idNovedad]);
        return $stmt->rowCount() > 0;
    }
}
