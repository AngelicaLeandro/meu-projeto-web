<?php

namespace Core;

class Auth
{
    public static function verificar()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: /projeto/public/?url=login');
            exit;
        }
    }

    public static function administrador()
    {
        self::verificar();

        if (
            !isset($_SESSION['tipo_usuario']) ||
            $_SESSION['tipo_usuario'] !== 'administrador'
        ) {
            header('Location: /projeto/public/?url=inicio');
            exit;
        }
    }

    public static function leitor()
    {
        self::verificar();

        if (
            !isset($_SESSION['tipo_usuario']) ||
            $_SESSION['tipo_usuario'] !== 'leitor'
        ) {
            header('Location: /projeto/public/?url=dashboard');
            exit;
        }
    }
}