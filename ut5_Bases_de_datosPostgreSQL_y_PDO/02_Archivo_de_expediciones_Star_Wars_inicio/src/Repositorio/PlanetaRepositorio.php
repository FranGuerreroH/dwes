<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Repositorio\CatalogoRepositorio;


final class PlanetaRepositorio extends CatalogoRepositorio
{
    public function tabla(): string
    {
        return 'planetas';
    }
}