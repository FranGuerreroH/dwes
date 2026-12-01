<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Libro;
use DomainException;

// Persistencia para el servidor local de aula con un único escritor.
final class JsonLibroRepository implements LibroRepository
{
    public function __construct(private readonly ArchivoJson $archivo) {}

    public function filaValida(array $f): bool
    {
        return is_int($f['id'] ?? null) && $f['id'] > 0
            && is_string($f['titulo'] ?? null) && trim($f['titulo']) !== '';
    }

    private function leerFilas(): array
    {
        $filas = $this->archivo->leer();

        $ids = [];

        foreach ($filas as $fila) {
            if (!is_array($fila) || !$this->filaValida($fila)
                || in_array($fila['id'], $ids, true)) {
                throw new \RuntimeException('El catálogo contiene un libro no válido o un ID repetido');
            }
            $ids[] = $fila['id'];
        }
        return $filas;
    }

    private function hidratar(array $f): Libro
    {
        return new Libro($f['id'], $f['titulo']);
    }

    public function todos(): array
    {
        return array_map(fn (array $fila) => $this->hidratar($fila), $this->leerFilas());
    }

    public function buscarPorId(int $id): ?Libro
    {
        foreach ($this->leerFilas() as $fila) {
            if ($fila['id'] === $id) {
                return $this->hidratar($fila);
            }
        }
        return null;
    }

    public function siguienteId(): int
    {
        $ids = array_column($this->leerFilas(), 'id');
        return $ids === [] ? 1 : max($ids) + 1;
    }

    public function guardar(Libro $libro): void
    {
        $nueva = [
            'id' => $libro->id,
            'titulo' => $libro->titulo,
        ];

        if (!$this->filaValida($nueva)) {
            throw new DomainException('Libro no válido');
        }

        $filas = $this->leerFilas();
        $posicion = null;

        foreach ($filas as $i => $fila) {
            if ($fila['id'] === $libro->id) {
                $posicion = $i;
            }
        }
        if ($posicion === null) {
            $filas[] = $nueva;
        } else {
            $filas[$posicion] = $nueva;
        }
        $this->archivo->escribir($filas);
    }

    public function borrar(int $id): bool
    {
        $filas = $this->leerFilas();
        foreach ($filas as $i => $fila) {
            if ($fila['id'] === $id) {
                unset($filas[$i]);
                $this->archivo->escribir(array_values($filas));
                return true;
            }
        }
        return false;
    }
}
