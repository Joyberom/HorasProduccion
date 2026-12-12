<?php

require_once __DIR__ . '/AuthMiddleware.php';
require_once __DIR__ . '/ResponseHelper.php';

abstract class BaseController
{
    protected array $usuario;

    public function __construct(array $rolesPermitidos = [])
    {
        // Si el token falta o es inválido, AuthMiddleware corta la ejecución aquí mismo
        $this->usuario = AuthMiddleware::autenticar();

        if (!empty($rolesPermitidos) && !in_array($this->usuario['rol'], $rolesPermitidos, true)) {
            responder(403, 'No tiene permisos para acceder a este recurso');
        }
    }
}