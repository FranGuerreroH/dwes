<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class ExpedicionRepositorio
{
    public function __construct(protected readonly PDO $pdo) {}

    public function tabla(): string
    {
        return 'expediciones';
    }

    public function listar(): array
    {
        $consulta = $this->pdo->query(
            'SELECT id, nombre FROM ' . $this->tabla() . ' ORDER BY id'
        );

        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare(
            'SELECT id, nombre FROM ' . $this->tabla() . ' WHERE id = :id'
        );
        $consulta->execute(['id' => $id]);
        $fila = $consulta->fetch();

        return $fila === false ? null : $fila;
    }

    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO ' . $this->tabla() . ' (nombre) VALUES (:nombre) RETURNING id'
        );
        $consulta->execute(['nombre' => $datos['nombre']]);

        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): int
    {
        $consulta = $this->pdo->prepare(
            'DELETE FROM ' . $this->tabla() . ' WHERE id = :id'
        );
        $consulta->execute(['id' => $id]);

        return $consulta->rowCount();
    }

    public function actualizar(int $id, string $nombre): int
    {
        $consulta = $this->pdo->prepare(
            'UPDATE ' . $this->tabla() . ' SET nombre = :nombre WHERE id = :id'
        );
        $consulta->execute(['id' => $id, 'nombre' => $nombre]);

        return $consulta->rowCount();
    }
}