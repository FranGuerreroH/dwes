<?php

declare(strict_types=1);

namespace Archivo\Soporte;

use DateTimeImmutable;

final class Entrada
{

    public static function id(mixed $valor): ?int
    {
        $id = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $id !== false ? $id : null;
    }

    public static function texto(mixed $valor): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $texto = trim($valor);
        return $texto !== '' ? $texto : null;
    }

    public static function fecha(mixed $valor): ?string
    {
        $texto = self::texto($valor);
        if ($texto === null) {
            return null;
        }

        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);
        if ($fecha === false || $fecha->format('Y-m-d') !== $texto) {
            return null;
        }

        return $texto;
    }
}
