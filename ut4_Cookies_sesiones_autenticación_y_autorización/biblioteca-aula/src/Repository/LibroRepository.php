<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Libro;

interface LibroRepository
{
    /** @return list<Libro> */
    public function todos(): array;
    public function buscarPorId(int $id): ?Libro;
    public function siguienteId(): int;
    public function guardar(Libro $libro): void;
    public function borrar(int $id): bool;
}
