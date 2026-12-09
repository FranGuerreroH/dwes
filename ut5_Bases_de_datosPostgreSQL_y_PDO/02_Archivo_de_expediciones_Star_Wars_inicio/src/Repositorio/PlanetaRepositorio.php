<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class PlanetaRepositorio
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(){
        $consulta = $this->pdo->query('SELECT id, nombre FROM planetas ORDER BY nombre');

        return $consulta->fetchAll() ?? null;
    }

    public function buscar(int $id): ?array
{
    $consulta = $this->pdo->prepare('SELECT id, nombre FROM planetas WHERE id = :id');
    $consulta->execute(['id' => $id]);
    $fila = $consulta->fetch();

    return $fila === false ? null : $fila;
}
}