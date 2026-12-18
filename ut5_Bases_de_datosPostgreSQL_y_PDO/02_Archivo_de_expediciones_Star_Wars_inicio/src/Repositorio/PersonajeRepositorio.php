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

    public function buscarPorNombre(string $nombre): array
    {
        $consulta = $this->pdo->prepare(
            'SELECT id, nombre FROM personajes WHERE nombre ILIKE :nombre ORDER BY id'
        );
        $consulta->execute(['nombre' => '%' . $nombre . '%']);

        return $consulta->fetchAll();
    }
}