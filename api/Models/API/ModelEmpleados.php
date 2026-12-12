<?php

require_once __DIR__ . '/../Conexion.php';

class ModelEmpleados {

    /* ============================================================
       OBTENER TODOS LOS EMPLEADOS
    ============================================================ */
    public function mdlObtenerTodosEmpleados() {

        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            SELECT
                Cedula,
                Nombres,
                FechaNacimiento,
                FechaIngreso,
                FechaRetiro,
                Cargo,
                Estado,
                Nomina,
                Area,
                fecha_registro,
                ultima_actualizacion
            FROM empleados
            ORDER BY Nombres ASC
        ");

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /* ============================================================
       OBTENER EMPLEADO POR CEDULA
    ============================================================ */
    public function mdlObtenerEmpleadoPorCedula(int $cedula) {

        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            SELECT
                Cedula,
                Nombres,
                FechaNacimiento,
                FechaIngreso,
                FechaRetiro,
                Cargo,
                Estado,
                Nomina,
                Area,
                fecha_registro,
                ultima_actualizacion
            FROM empleados
            WHERE Cedula = :Cedula
            LIMIT 1
        ");

        $stmt->bindParam(':Cedula', $cedula, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* ============================================================
       VERIFICAR SI EXISTE EMPLEADO
    ============================================================ */
    public function mdlExisteEmpleado(int $cedula): bool {

        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM empleados
            WHERE Cedula = :Cedula
        ");

        $stmt->bindParam(':Cedula', $cedula, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() > 0;
    }

    /* ============================================================
       CREAR EMPLEADO
    ============================================================ */
    public function mdlCrearEmpleado(array $datos) {

        $pdo = Conexion::conectar();

        $columnas = [
            'Cedula',
            'Nombres',
            'FechaNacimiento',
            'Cargo',
            'Estado',
            'Nomina',
            'Area'
        ];
        $valores = [
            ':Cedula',
            ':Nombres',
            ':FechaNacimiento',
            ':Cargo',
            ':Estado',
            ':Nomina',
            ':Area'
        ];

        if (array_key_exists('FechaIngreso', $datos)) {
            $columnas[] = 'FechaIngreso';
            $valores[] = ':FechaIngreso';
        }

        if (array_key_exists('FechaRetiro', $datos)) {
            $columnas[] = 'FechaRetiro';
            $valores[] = ':FechaRetiro';
        }

        $stmt = $pdo->prepare("
            INSERT INTO empleados (" . implode(', ', $columnas) . ")
            VALUES (" . implode(', ', $valores) . ")
        ");

        $stmt->bindValue(':Cedula', $datos['Cedula'], PDO::PARAM_INT);
        $stmt->bindValue(':Nombres', $datos['Nombres'], PDO::PARAM_STR);

        $stmt->bindValue(
            ':FechaNacimiento',
            $datos['FechaNacimiento'],
            $datos['FechaNacimiento'] !== null
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':Cargo',
            $datos['Cargo'],
            $datos['Cargo'] !== null
                ? PDO::PARAM_STR
                : PDO::PARAM_NULL
        );

        $stmt->bindValue(
            ':Estado',
            $datos['Estado'],
            $datos['Estado'] === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR
        );

        $stmt->bindValue(':Nomina', $datos['Nomina'], PDO::PARAM_STR);
        $stmt->bindValue(':Area', $datos['Area'], PDO::PARAM_STR);

        foreach (['FechaIngreso', 'FechaRetiro'] as $campo) {
            if (array_key_exists($campo, $datos)) {
                $stmt->bindValue(
                    ':' . $campo,
                    $datos[$campo],
                    $datos[$campo] === null
                        ? PDO::PARAM_NULL
                        : PDO::PARAM_STR
                );
            }
        }

        $stmt->execute();

        return $this->mdlObtenerEmpleadoPorCedula($datos['Cedula']);
    }

    /* ============================================================
       ACTUALIZAR EMPLEADO
    ============================================================ */
    public function mdlActualizarEmpleado(int $cedula, array $datos) {

        if (empty($datos)) {
            return $this->mdlObtenerEmpleadoPorCedula($cedula);
        }

        $pdo = Conexion::conectar();

        $campos = [];
        $parametros = [
            ':Cedula' => $cedula
        ];

        foreach ($datos as $campo => $valor) {
            $campos[] = "`$campo` = :$campo";
            $parametros[":$campo"] = $valor;
        }

        $sql = "
            UPDATE empleados
            SET " . implode(', ', $campos) . "
            WHERE Cedula = :Cedula
        ";

        $stmt = $pdo->prepare($sql);

        foreach ($parametros as $parametro => $valor) {

            if ($parametro === ':Cedula') {

                $stmt->bindValue(
                    $parametro,
                    $valor,
                    PDO::PARAM_INT
                );

            } else {

                $stmt->bindValue(
                    $parametro,
                    $valor,
                    $valor === null
                        ? PDO::PARAM_NULL
                        : PDO::PARAM_STR
                );
            }
        }

        $stmt->execute();

        return $this->mdlObtenerEmpleadoPorCedula($cedula);
    }

    /* ============================================================
       ELIMINAR EMPLEADO
    ============================================================ */
    public function mdlEliminarEmpleado(int $cedula): bool {

        $pdo = Conexion::conectar();

        $stmt = $pdo->prepare("
            DELETE FROM empleados
            WHERE Cedula = :Cedula
        ");

        $stmt->bindParam(':Cedula', $cedula, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}