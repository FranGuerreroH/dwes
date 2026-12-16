<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class BaseRepositorio
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(): array
    {
        $consulta = $this->pdo->query('SELECT b.id, b.nombre, b.planeta_id, p.nombre AS nombre_planeta, p.id AS id_planeta FROM bases b INNER JOIN planetas p ON b.planeta_id = p.id ORDER BY b.id');

        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare('SELECT b.id, b.nombre, b.planeta_id, p.nombre AS nombre_planeta, p.id AS id_planeta FROM bases b INNER JOIN planetas p ON b.planeta_id = p.id WHERE b.id = :id');
        $consulta->execute(['id' => $id]);
        $base = $consulta->fetch();

        return $base === false ? null : $base;
    }

    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare('INSERT INTO bases (nombre) VALUES (:nombre) RETURNING ID');
        $consulta->execute(['nombre' => $datos['nombre']]);

        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): int
    {
        $consulta = $this->pdo->prepare('DELETE FROM bases WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount();
    }

    public function actualizar(int $id, string $nombre): int
    {
        $consulta = $this->pdo->prepare('UPDATE bases SET nombre = :nombre WHERE id = :id');
        $consulta->execute(['id' => $id, 'nombre' => $nombre]);
        return $consulta->rowCount();
    }
}