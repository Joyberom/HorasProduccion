<?php

require_once __DIR__ . '/../Conexion.php';

class ModelInspector
{
    public function mdlObtenerTodos(): array
    {
        $sql = "
            SELECT Cedula, Nombre, Estado, Notas, fecha_registro, ultima_actualizacion
            FROM inspector
            ORDER BY Nombre, Cedula
        ";

        return Conexion::conectar()->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerPorCedula(int $cedula): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT Cedula, Nombre, Estado, Notas, fecha_registro, ultima_actualizacion
            FROM inspector
            WHERE Cedula = :cedula
            LIMIT 1
        ");
        $stmt->execute([':cedula' => $cedula]);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    public function mdlExiste(int $cedula): bool
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT 1 FROM inspector WHERE Cedula = :cedula LIMIT 1
        ");
        $stmt->execute([':cedula' => $cedula]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrear(array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            INSERT INTO inspector (Cedula, Nombre, Estado, Notas)
            VALUES (:cedula, :nombre, :estado, :notas)
        ");
        $stmt->execute([
            ':cedula' => $datos['Cedula'],
            ':nombre' => $datos['Nombre'],
            ':estado' => $datos['Estado'],
            ':notas' => $datos['Notas']
        ]);

        return $this->mdlObtenerPorCedula((int) $datos['Cedula']);
    }

    public function mdlActualizar(int $cedula, array $datos): ?array
    {
        $campos = [];
        $parametros = [':cedula' => $cedula];
        foreach (['Nombre', 'Estado', 'Notas'] as $campo) {
            if (array_key_exists($campo, $datos)) {
                $campos[] = "`$campo` = :$campo";
                $parametros[":$campo"] = $datos[$campo];
            }
        }

        if ($campos) {
            $stmt = Conexion::conectar()->prepare(
                'UPDATE inspector SET ' . implode(', ', $campos) . ' WHERE Cedula = :cedula'
            );
            $stmt->execute($parametros);
        }

        return $this->mdlObtenerPorCedula($cedula);
    }

    public function mdlEliminar(int $cedula): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM inspector WHERE Cedula = :cedula
        ");
        $stmt->execute([':cedula' => $cedula]);

        return $stmt->rowCount() > 0;
    }
}
