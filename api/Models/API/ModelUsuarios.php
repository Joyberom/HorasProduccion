<?php

require_once __DIR__ . '/../Conexion.php';

class ModelUsuarios
{
    private const CAMPOS_SEGUROS = "
        idUsuario, Usuario, Nombre, idEmpleado, Rol, Imagen, Activo, Fecha_F1, Fecha_F2,
        fecha_registro, ultima_actualizacion
    ";

    public function mdlObtenerTodosUsuarios()
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT " . self::CAMPOS_SEGUROS . "
            FROM usuarios
            ORDER BY idUsuario DESC
        ";

        return $pdo->query($sql)->fetchAll();
    }

    public function mdlObtenerUsuarioPorId(int $id)
    {
        $pdo = Conexion::conectar();

        $sql = "
            SELECT " . self::CAMPOS_SEGUROS . "
            FROM usuarios
            WHERE idUsuario = :id
            LIMIT 1
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        $resultado = $stmt->fetch();

        return $resultado ?: null;
    }

    public function mdlExisteUsuarioPorId(int $id): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("SELECT 1 FROM usuarios WHERE idUsuario = :id LIMIT 1");
        $stmt->execute([':id' => $id]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlExisteUsuarioPorNombre(string $usuario): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("SELECT 1 FROM usuarios WHERE Usuario = :usuario LIMIT 1");
        $stmt->execute([':usuario' => $usuario]);

        return (bool) $stmt->fetchColumn();
    }

    public function mdlCrearUsuario(array $datos)
    {
        $pdo = Conexion::conectar();

        $sql = "
            INSERT INTO usuarios
                (Usuario, Password, Nombre, idEmpleado, Rol, Imagen, Activo, Fecha_F1, Fecha_F2)
            VALUES
                (:usuario, :password, :nombre, :idEmpleado, :rol, :imagen, :activo, :fecha_f1, :fecha_f2)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario'    => $datos['Usuario'],
            ':password'   => $datos['Password'], // ya viene hasheado desde el controller
            ':nombre'     => $datos['Nombre'],
            ':idEmpleado' => $datos['idEmpleado'],
            ':rol'        => $datos['Rol'],
            ':imagen'     => $datos['Imagen'],
            ':activo'     => $datos['Activo'],
            ':fecha_f1'   => $datos['Fecha_F1'],
            ':fecha_f2'   => $datos['Fecha_F2'],
        ]);

        $id = (int) $pdo->lastInsertId();

        return $this->mdlObtenerUsuarioPorId($id);
    }

    public function mdlActualizarUsuario(int $id, array $datos)
    {
        if (empty($datos)) {
            return $this->mdlObtenerUsuarioPorId($id);
        }

        $set = [];
        $params = [':id' => $id];

        foreach ($datos as $campo => $valor) {
            $set[] = "`$campo` = :$campo";
            $params[":$campo"] = $valor;
        }

        $pdo = Conexion::conectar();

        $sql = "UPDATE usuarios SET " . implode(', ', $set) . " WHERE idUsuario = :id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $this->mdlObtenerUsuarioPorId($id);
    }

    public function mdlEliminarUsuario(int $id): bool
    {
        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE idUsuario = :id");
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}