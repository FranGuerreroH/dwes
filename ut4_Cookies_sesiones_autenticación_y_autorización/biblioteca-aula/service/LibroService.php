<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Libro;
use App\Repository\LibroRepository;
use DomainException;

final class LibroService
{
    public function __construct(private LibroRepository $libros) {}

    public function crear(string $titulo): Libro
    {
        $libro = new Libro(
            $this->libros->siguienteId(),
            trim($titulo)
        );

        $this->libros->guardar($libro);
        return $libro;
    }

    public function borrar(int $id): void
    {
        if (!$this->libros->borrar($id)) {
            throw new DomainException('Libro no encontrado');
        }
    }
}
