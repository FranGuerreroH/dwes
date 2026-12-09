<?php

declare(strict_types=1);

namespace Archivo\Soporte;

use DateTimeImmutable;

final class Entrada
{

    public static function id(mixed $valor): ?int
    {
        if (!is_int($valor) && !is_string($valor)) {
            return null;
        }

        $id = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]);
        return $id !== false ? $id : null;
    }

    public static function texto(mixed $valor): ?string
    {
        if (!is_string($valor)) {
            return null;
        }

        $texto = trim($valor);
        $longitud = mb_strlen($texto, 'UTF-8');

        return $longitud >= 1 && $longitud <= 80 ? $texto : null;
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
