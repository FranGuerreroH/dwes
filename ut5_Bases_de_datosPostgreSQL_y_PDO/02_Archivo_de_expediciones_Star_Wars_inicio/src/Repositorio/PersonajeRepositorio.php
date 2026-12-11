<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class PersonajeRepositorio
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(): array
    {
        $consulta = $this->pdo->query('SELECT id, nombre FROM personajes ORDER BY id');

        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare('SELECT id, nombre FROM personajes WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $personaje = $consulta->fetch();

        return $personaje === false ? null : $personaje;
    }

    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare('INSERT INTO personajes (nombre) VALUES (:nombre) RETURNING ID');
        $consulta->execute(['nombre' => $datos['nombre']]);

        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): int
    {
        $consulta = $this->pdo->prepare('DELETE FROM personajes WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount();
    }

    public function actualizar(int $id, string $nombre): int
    {
        $consulta = $this->pdo->prepare('UPDATE personajes SET nombre = :nombre WHERE id = :id');
        $consulta->execute(['id' => $id, 'nombre' => $nombre]);
        return $consulta->rowCount();
    }
}