<?php

declare(strict_types=1);

use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Vista;

final class Acceso
{
    public function __construct(private readonly PDO $pdo) {}

    public function consultar(): bool
    {
        if (Sesion::rol() === null) {
            return false;
        }
        return true;
    }

    public static function gestionar(): bool
    {
        if (!self::consultar()) {
            return false;
        }

        if (Sesion::rol() !== Sesion::GESTOR) {
            Vista::error(403, 'Solo para usuarios gestores');
            return false;
        }
        return true;
    }
}