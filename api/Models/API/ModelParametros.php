<?php

require_once __DIR__ . '/../Conexion.php';

class ModelParametros
{
    public function mdlObtenerEmpleados(
        ?string $nombres = null,
        ?int $cedula = null,
        ?string $estado = null
    ): array {
        $pdo = Conexion::conectar();
        $where = ['Estado = :estado'];
        $params = [':estado' => $estado ?? 'Activo'];

        if ($cedula !== null) {
            $where[] = 'Cedula = :cedula';
            $params[':cedula'] = $cedula;
        }

        if ($nombres !== null) {
            $where[] = 'Nombres = :nombres';
            $params[':nombres'] = $nombres;
        }

        $campos = $cedula !== null || $nombres !== null
            ? 'Cedula, Nombres, Cargo, FechaNacimiento'
            : 'Cedula, Nombres';

        $sql = "SELECT {$campos} FROM empleados";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY Nombres ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerSupervisores(?string $nombre = null, ?int $cedula = null): array
    {
        $pdo = Conexion::conectar();
        $sql = "
            SELECT
                COALESCE(e.Cedula, u.idEmpleado) AS Cedula,
                COALESCE(e.Cedula, u.idEmpleado) AS idSupervisor,
                COALESCE(e.Nombres, u.Nombre) AS Nombres,
                u.idEmpleado,
                u.Nombre,
                u.Rol,
                e.Cargo
            FROM usuarios AS u
            LEFT JOIN empleados AS e ON e.Cedula = u.idEmpleado
            WHERE u.Rol = 'Supervisor'
        ";
        $params = [];

        if ($cedula !== null) {
            $sql .= ' AND COALESCE(e.Cedula, u.idEmpleado) = :cedula';
            $params[':cedula'] = $cedula;
        }

        if ($nombre !== null) {
            $sql .= ' AND u.Nombre = :nombre';
            $params[':nombre'] = $nombre;
        }

        $sql .= ' ORDER BY u.Nombre ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerLabores(?string $descripcion = null, ?int $codigo = null): array
    {
        $pdo = Conexion::conectar();
        $where = [];
        $params = [];

        if ($codigo !== null) {
            $where[] = 'CodigoLabor = :codigo';
            $params[':codigo'] = $codigo;
        }

        if ($descripcion !== null) {
            $where[] = 'Codigoylabor = :descripcion';
            $params[':descripcion'] = $descripcion;
        }

        $sql = 'SELECT CodigoLabor, Codigoylabor FROM labores';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY CodigoLabor ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerMaquinaria(?string $nombre = null, ?int $id = null): array
    {
        $pdo = Conexion::conectar();
        $where = [];
        $params = [];

        if ($id !== null) {
            $where[] = 'idMaquinaria = :id';
            $params[':id'] = $id;
        }

        if ($nombre !== null) {
            $where[] = 'Maquinaria = :nombre';
            $params[':nombre'] = $nombre;
        }

        $sql = 'SELECT idMaquinaria, Maquinaria FROM maquinaria';
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY idMaquinaria ASC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerProyectos(
        ?string $descripcion = null,
        ?string $codigo = null,
        ?string $estado = null
    ): array {
        $pdo = Conexion::conectar();
        $where = ['Estado = :estado'];
        $params = [':estado' => $estado ?? 'Activo'];

        if ($codigo !== null) {
            $where[] = 'Codigo = :codigo';
            $params[':codigo'] = $codigo;
        }

        if ($descripcion !== null) {
            $where[] = 'Descripcion = :descripcion';
            $params[':descripcion'] = $descripcion;
        }

        $sql = "
            SELECT Codigo, Descripcion, CONCAT(Codigo, ' - ', Descripcion) AS CodigoDescripcion, Estado, Fechainicio, FechaFinalizacion
            FROM proyectos
            WHERE " . implode(' AND ', $where) . "
            ORDER BY Codigo ASC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerCargos(?string $nombre = null, ?string $estado = null): array
    {
        $pdo = Conexion::conectar();
        $where = [];
        $params = [];

        if ($nombre !== null) {
            $where[] = 'NombreCargo = :nombre';
            $params[':nombre'] = $nombre;
        }

        if ($estado !== null) {
            $where[] = 'Estado = :estado';
            $params[':estado'] = $estado;
        }

        $sql = '
            SELECT IdCargo, NombreCargo, Descripcion, Estado
            FROM cargos
            ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . '
            ORDER BY IdCargo ASC
        ';
 
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
