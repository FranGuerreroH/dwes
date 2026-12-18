<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use Archivo\Repositorio\CatalogoRepositorio;


final class PersonajeRepositorio extends CatalogoRepositorio
{
    public function tabla(): string
    {
        return 'personajes';
    }
}