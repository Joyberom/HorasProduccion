<?php

require_once __DIR__ . '/../Conexion.php';

class ModelHorariosLaborales
{
    public function mdlListar(): array
    {
        $stmt = Conexion::conectar()->query("
            SELECT DiaSemana, Entrada, Salida, AlmuerzoMinutos
            FROM horarios_laborales
            ORDER BY DiaSemana
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function mdlObtenerPorDia(int $diaSemana): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            SELECT DiaSemana, Entrada, Salida, AlmuerzoMinutos
            FROM horarios_laborales
            WHERE DiaSemana = :diaSemana
            LIMIT 1
        ");
        $stmt->execute([':diaSemana' => $diaSemana]);
        $horario = $stmt->fetch(PDO::FETCH_ASSOC);
        return $horario ?: null;
    }

    public function mdlCrear(array $datos): array
    {
        $stmt = Conexion::conectar()->prepare("
            INSERT INTO horarios_laborales
                (DiaSemana, Entrada, Salida, AlmuerzoMinutos)
            VALUES
                (:diaSemana, :entrada, :salida, :almuerzoMinutos)
        ");
        $stmt->execute([
            ':diaSemana' => $datos['DiaSemana'],
            ':entrada' => $datos['Entrada'],
            ':salida' => $datos['Salida'],
            ':almuerzoMinutos' => $datos['AlmuerzoMinutos']
        ]);
        return $this->mdlObtenerPorDia($datos['DiaSemana']);
    }

    public function mdlActualizar(int $diaSemana, array $datos): ?array
    {
        $stmt = Conexion::conectar()->prepare("
            UPDATE horarios_laborales
            SET Entrada = :entrada, Salida = :salida,
                AlmuerzoMinutos = :almuerzoMinutos
            WHERE DiaSemana = :diaSemana
        ");
        $stmt->execute([
            ':entrada' => $datos['Entrada'],
            ':salida' => $datos['Salida'],
            ':almuerzoMinutos' => $datos['AlmuerzoMinutos'],
            ':diaSemana' => $diaSemana
        ]);
        return $this->mdlObtenerPorDia($diaSemana);
    }

    public function mdlEliminar(int $diaSemana): bool
    {
        $stmt = Conexion::conectar()->prepare("
            DELETE FROM horarios_laborales WHERE DiaSemana = :diaSemana
        ");
        $stmt->execute([':diaSemana' => $diaSemana]);
        return $stmt->rowCount() > 0;
    }
}
