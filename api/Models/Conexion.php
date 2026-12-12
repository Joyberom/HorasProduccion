<?php

require_once __DIR__ . '/../Config/ConfigDb.php';

class Conexion
{
    public static function conectar()
    {
        return ConfigDb::getConnection();
    }
}